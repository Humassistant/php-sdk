<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Humassistant\Sdk\Exceptions\AuthenticationException;
use Humassistant\Sdk\Exceptions\ValidationException;
use Humassistant\Sdk\HttpClient;
use Humassistant\Sdk\Humassistant;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class SdkContractTest extends TestCase
{
    private array $history = [];

    private function client(array $responses, ?string $apiKey = null): Humassistant
    {
        $client = new Humassistant(organizationUuid: 'org', apiKey: $apiKey);
        $handler = HandlerStack::create(new MockHandler($responses));
        $handler->push(Middleware::history($this->history));
        (new ReflectionProperty(HttpClient::class, 'client'))->setValue(
            $client->getHttpClient(),
            new Client(['handler' => $handler, 'base_uri' => 'https://example.invalid/api/']),
        );
        return $client;
    }

    public function testApiKeyIsExchangedOnlyOnceAndIsNeverUsedAsBearer(): void
    {
        $client = $this->client([
            new Response(200, [], '{"data":{"access_token":"jwt"}}'),
            new Response(200, [], '[]'),
            new Response(200, [], '[]'),
        ], 'key');
        $client->customers()->list();
        $client->tasks()->counts();
        [$exchange, $customers, $tasks] = array_column($this->history, 'request');
        self::assertSame('/api/auth/token', $exchange->getUri()->getPath());
        self::assertJsonStringEqualsJsonString('{"key":"key"}', (string) $exchange->getBody());
        self::assertFalse($exchange->hasHeader('Authorization'));
        self::assertSame('Bearer jwt', $customers->getHeaderLine('Authorization'));
        self::assertSame('org', $customers->getHeaderLine('X-Organization-Uuid'));
        self::assertSame('Bearer jwt', $tasks->getHeaderLine('Authorization'));
    }

    public function testFailedKeyExchangeDoesNotDispatchTheBusinessOperation(): void
    {
        $client = $this->client([new Response(200, [], '{"data":{}}')], 'key');
        try {
            $client->campaigns()->activate('uuid');
            self::fail('Expected an invalid exchange to stop the request');
        } catch (AuthenticationException $e) {
            self::assertCount(1, $this->history);
        }
    }

    public function testDownloadsReturnOriginalBytesAndPropagateApiErrors(): void
    {
        $csv = "email\texternal_id\r\n";
        $pdf = "%PDF-1.7\x00\xff";
        $client = $this->client([new Response(200, [], $csv), new Response(200, [], $pdf),
            new Response(422, [], '{"message":"Invalid","errors":{"format":["Invalid"]}}')]);
        self::assertSame($csv, $client->customers()->importTemplate('tsv'));
        self::assertSame('format=tsv', $this->history[0]['request']->getUri()->getQuery());
        self::assertSame($pdf, $client->affiliates()->downloadInvoice('invoice-id'));
        $this->expectException(ValidationException::class);
        $client->customers()->importTemplate();
    }

    public function testPreviewAndExecuteSendFileAndStructuredMultipartFields(): void
    {
        $client = $this->client([new Response(200, [], '{}'), new Response(200, [], '{}')]);
        $path = tempnam(sys_get_temp_dir(), 'customers-');
        try {
            file_put_contents($path, "email\nexample@example.org\n");
            $options = ['customer_unique_key' => 'email', 'column_mapping' => ['address' => 'email'],
                'tag_uuids' => ['tag-uuid'], 'duplicate_risk_token' => 'confirmed'];
            $client->customers()->importPreview($path, $options);
            $client->customers()->importExecute($path, $options);
            foreach (['preview', 'execute'] as $i => $action) {
                $request = $this->history[$i]['request'];
                self::assertSame("/api/customers/import/{$action}", $request->getUri()->getPath());
                self::assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));
                $body = (string) $request->getBody();
                self::assertStringContainsString('name="file"; filename="' . basename($path) . '"', $body);
                self::assertStringContainsString("email\nexample@example.org\n", $body);
                self::assertStringContainsString('name="column_mapping[address]"', $body);
                self::assertStringContainsString('name="tag_uuids[0]"', $body);
                self::assertStringContainsString('name="duplicate_risk_token"', $body);
            }
        } finally {
            unlink($path);
        }
    }

    public function testHistoryUsesTheOldestMessageAsCursorAndStopsAtLastPage(): void
    {
        $client = $this->client([
            new Response(200, [], '{"data":{"messages":[{"uuid":"b"},{"uuid":"c"}],"messages_meta":{"has_more":true}}}'),
            new Response(200, [], '{"data":[{"uuid":"a"}],"meta":{"has_more":false}}'),
        ]);
        $history = $client->threads()->iterateMessages('thread');
        self::assertCount(0, $this->history);
        self::assertSame(['c', 'b', 'a'], array_column(iterator_to_array($history), 'uuid'));
        self::assertSame('before=b', $this->history[1]['request']->getUri()->getQuery());
    }

    public function testOptionalAttachmentsUseMultipartAndPlainTicketsUseJson(): void
    {
        $client = $this->client([new Response(200, [], '{}'), new Response(200, [], '{}')]);
        $data = ['title' => 'Example', 'message' => 'Details', 'category' => 'other'];
        $client->support()->create($data);
        $client->support()->addMessage('ticket', ['message' => 'Details'], [__FILE__, __FILE__]);
        self::assertSame($data, json_decode((string) $this->history[0]['request']->getBody(), true));
        $request = $this->history[1]['request'];
        self::assertSame('/api/support/ticket/messages', $request->getUri()->getPath());
        self::assertStringContainsString('name="attachments[0]"; filename=', (string) $request->getBody());
        self::assertStringContainsString('name="attachments[1]"; filename=', (string) $request->getBody());
    }

    public function testRevisionAndPreviewFieldsReachTheApplicationApi(): void
    {
        $client = $this->client([new Response(200, [], '{}'), new Response(200, [], '{}')]);
        $client->organizations()->deleteMarketingDocument('org', 'doc', ['revision' => 3]);
        $client->sites()->setLayout(['layout_key' => 'default', 'dry_run' => true]);
        [$delete, $preview] = array_column($this->history, 'request');
        self::assertSame('DELETE', $delete->getMethod());
        self::assertSame('/api/organizations/org/marketing-documents/doc', $delete->getUri()->getPath());
        self::assertJsonStringEqualsJsonString('{"revision":3}', (string) $delete->getBody());
        self::assertSame('PUT', $preview->getMethod());
        self::assertJsonStringEqualsJsonString('{"layout_key":"default","dry_run":true}', (string) $preview->getBody());
    }

    public function testSetupAndSsoPassTheValidatedFieldsAndKeepTheSessionToken(): void
    {
        $client = $this->client([new Response(200, [], '{}'), new Response(200, [], '{"data":{"access_token":"jwt"}}')]);
        $client->auth()->validateSetupToken('secret', 'a@example.org');
        $client->auth()->exchangeSSOToken('temporary', 'device');
        self::assertJsonStringEqualsJsonString('{"token":"secret","email":"a@example.org"}', (string) $this->history[0]['request']->getBody());
        self::assertJsonStringEqualsJsonString('{"temp_token":"temporary","device_uuid":"device"}', (string) $this->history[1]['request']->getBody());
        self::assertSame('jwt', $client->getToken());
    }
}
