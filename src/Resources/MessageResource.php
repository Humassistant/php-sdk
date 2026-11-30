<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class MessageResource extends Resource
{
    public function create(array $data): array
    {
        return $this->http->post('messages', $data);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("messages/{$uuid}", $query);
    }
}
