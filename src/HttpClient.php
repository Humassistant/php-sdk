<?php

declare(strict_types=1);

namespace Humassistant\Sdk;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\ResponseInterface;
use Humassistant\Sdk\Exceptions\AuthenticationException;
use Humassistant\Sdk\Exceptions\HumassistantException;
use Humassistant\Sdk\Exceptions\NotFoundException;
use Humassistant\Sdk\Exceptions\RateLimitException;
use Humassistant\Sdk\Exceptions\ValidationException;

class HttpClient
{
    private Client $client;

    private ?string $organizationUuid = null;

    public function __construct(
        private string $baseUrl,
        private ?string $token = null,
        private ?string $apiKey = null,
        private int $timeout = 30,
    ) {
        $this->client = new Client([
            'base_uri' => rtrim($this->baseUrl, '/') . '/',
            'timeout' => $this->timeout,
            'http_errors' => true,
        ]);
    }

    public function setToken(string $token): void
    {
        $this->token = $token;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setOrganizationUuid(string $uuid): void
    {
        $this->organizationUuid = $uuid;
    }

    public function getOrganizationUuid(): ?string
    {
        return $this->organizationUuid;
    }

    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, ['query' => $query]);
    }

    public function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, ['json' => $data]);
    }

    public function put(string $uri, array $data = []): array
    {
        return $this->request('PUT', $uri, ['json' => $data]);
    }

    public function patch(string $uri, array $data = []): array
    {
        return $this->request('PATCH', $uri, ['json' => $data]);
    }

    public function delete(string $uri, array $data = []): array
    {
        return $this->request('DELETE', $uri, ['json' => $data]);
    }

    public function upload(string $uri, string $filePath, string $fieldName = 'file', array $data = []): array
    {
        return $this->postFiles($uri, [$fieldName => $filePath], $data);
    }

    /** Send local files and regular form fields in a multipart request. */
    public function postFiles(string $uri, array $files, array $data = []): array
    {
        $parts = [];
        foreach ($files as $field => $path) {
            $localPath = is_string($path) && $path !== '' ? realpath($path) : false;
            if ($localPath === false || !is_file($localPath)) {
                throw new \InvalidArgumentException("Expected a local file path for {$field}.");
            }
            $parts[] = [
                'name' => $field,
                'contents' => Utils::tryFopen($localPath, 'rb'),
                'filename' => basename($path),
            ];
        }

        foreach ($data as $field => $value) {
            $this->appendFormField($parts, (string) $field, $value);
        }

        return $this->request('POST', $uri, ['multipart' => $parts]);
    }

    private function appendFormField(array &$parts, string $name, mixed $value): void
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $this->appendFormField($parts, "{$name}[{$key}]", $item);
            }
        } elseif ($value !== null) {
            $parts[] = ['name' => $name, 'contents' => is_bool($value) ? (string) (int) $value : (string) $value];
        }
    }

    /** Return the original bytes for a CSV, model, or other file response. */
    public function download(string $uri, array $query = []): string
    {
        return $this->send('GET', $uri, ['query' => $query])->getBody()->getContents();
    }

    private function request(string $method, string $uri, array $options = []): array
    {
        $body = $this->send($method, $uri, $options)->getBody()->getContents();
        if ($body === '') {
            return [];
        }

        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new HumassistantException('Invalid JSON response', 0, $e);
        }

        if (!is_array($data)) {
            throw new HumassistantException('Expected a JSON object or array.');
        }
        return $data;
    }

    private function send(string $method, string $uri, array $options): ResponseInterface
    {
        if ($this->token === null && $this->apiKey !== null && $uri !== 'auth/token') {
            $exchange = $this->post('auth/token', ['key' => $this->apiKey]);
            $token = $exchange['data']['access_token'] ?? null;
            if (!is_string($token) || $token === '') {
                throw new AuthenticationException('The API key exchange returned no access token.');
            }
            $this->setToken($token);
        }
        $options['headers'] = $this->buildHeaders($options);

        try {
            return $this->client->request($method, ltrim($uri, '/'), $options);
        } catch (ClientException $e) {
            $this->handleClientException($e);
        } catch (ServerException $e) {
            throw new HumassistantException(
                'Server error: ' . $e->getResponse()->getBody()->getContents(),
                $e->getCode(),
                $e,
            );
        }
    }

    private function buildHeaders(array $options): array
    {
        $headers = [
            'Accept' => 'application/json',
        ];

        if (! isset($options['multipart'])) {
            $headers['Content-Type'] = 'application/json';
        }

        if ($this->token) {
            $headers['Authorization'] = 'Bearer ' . $this->token;
        }

        if ($this->organizationUuid) {
            $headers['X-Organization-Uuid'] = $this->organizationUuid;
        }

        return $headers;
    }

    private function handleClientException(ClientException $e): never
    {
        $statusCode = $e->getResponse()->getStatusCode();
        $body = json_decode($e->getResponse()->getBody()->getContents(), true) ?? [];
        $message = $body['message'] ?? $body['error'] ?? $e->getMessage();
        if (!is_string($message)) {
            $message = $e->getMessage();
        }

        throw match ($statusCode) {
            401 => new AuthenticationException($message, $statusCode, $e),
            403 => new AuthenticationException($message, $statusCode, $e),
            404 => new NotFoundException($message, $statusCode, $e),
            422 => new ValidationException($message, $body['errors'] ?? [], $statusCode, $e),
            429 => new RateLimitException($message, $statusCode, $e),
            default => new HumassistantException($message, $statusCode, $e),
        };
    }
}
