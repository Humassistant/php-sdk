<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Humassistant\Sdk\HttpClient;
use Humassistant\Sdk\Humassistant;
use Humassistant\Sdk\Resources\Resource;

require dirname(__DIR__) . '/vendor/autoload.php';

if ($argc !== 2 || !is_file($argv[1])) {
    fwrite(STDERR, "Usage: php tests/verify-openapi.php /path/to/docs.json\n");
    exit(2);
}
$spec = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$expected = [];
foreach ($spec['paths'] as $path => $operations) {
    // Provider callbacks, public embed runtime, framework routes and legacy auth aliases.
    if (preg_match('~^/(public/|webhooks/|broadcasting/|integrations/oauth/[^/]+/callback$)~', $path)
        || in_array($path, ['/login', '/register', '/forgot-password', '/reset-password', '/token'], true)) {
        continue;
    }
    foreach ($operations as $verb => $_) {
        if (in_array($verb, ['get', 'post', 'patch', 'put', 'delete'], true)) {
            $expected[strtoupper($verb) . ' ' . preg_replace('/\{[^}]+\}/', '{}', $path)] = true;
        }
    }
}

$sdk = new Humassistant(token: 'test-token', organizationUuid: 'test-org');
$history = [];
$mock = new MockHandler();
$stack = HandlerStack::create($mock);
$stack->push(Middleware::history($history));
(new ReflectionProperty(HttpClient::class, 'client'))->setValue(
    $sdk->getHttpClient(),
    new Client(['base_uri' => 'https://example.invalid/api/', 'handler' => $stack]),
);

$covered = [];
foreach ((new ReflectionClass($sdk))->getMethods(ReflectionMethod::IS_PUBLIC) as $factory) {
    if (!is_subclass_of((string) $factory->getReturnType(), Resource::class)) {
        continue;
    }
    $resource = $factory->invoke($sdk);
    foreach ((new ReflectionClass($resource))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if ($method->isConstructor() || $method->getName() === 'iterateMessages') {
            continue;
        }
        $arguments = [];
        foreach ($method->getParameters() as $parameter) {
            if ($parameter->isOptional()) {
                break;
            }
            $arguments[] = match (true) {
                $parameter->getName() === 'filePath' => __FILE__,
                (string) $parameter->getType() === 'array' => [],
                default => '__sdk_parameter__',
            };
        }
        $mock->append(new Response(200, [], '{}'));
        $method->invokeArgs($resource, $arguments);
        $request = array_pop($history)['request'];
        $path = substr($request->getUri()->getPath(), strlen('/api'));
        $key = $request->getMethod() . ' ' . str_replace('__sdk_parameter__', '{}', $path);
        $covered[$key] = $factory->getName() . '()->' . $method->getName();
    }
}

$missing = array_diff_key($expected, $covered);
$obsolete = array_diff_key($covered, $expected);
foreach ($missing as $key => $_) {
    fwrite(STDERR, "Missing: {$key}\n");
}
foreach ($obsolete as $key => $method) {
    fwrite(STDERR, "Unrecognized: {$method} calls {$key}\n");
}
printf("%d of %d application operations covered; %d unrecognized.\n",
    count(array_intersect_key($expected, $covered)), count($expected), count($obsolete));
exit($missing || $obsolete ? 1 : 0);
