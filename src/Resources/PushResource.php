<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class PushResource extends Resource
{
    public function config(array $query = []): array
    {
        return $this->http->get('push/config', $query);
    }

    public function subscribe(array $data): array
    {
        return $this->http->post('push/subscriptions', $data);
    }

    public function unsubscribe(array $data = []): array
    {
        return $this->http->delete('push/subscriptions', $data);
    }

    public function test(array $data = []): array
    {
        return $this->http->post('push/test', $data);
    }

    public function registerDevice(string $deviceUuid, array $data): array
    {
        return $this->http->put("push/devices/{$deviceUuid}", $data);
    }

    public function deleteDevice(string $deviceUuid, array $data = []): array
    {
        return $this->http->delete("push/devices/{$deviceUuid}", $data);
    }
}
