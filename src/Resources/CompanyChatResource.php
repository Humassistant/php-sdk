<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class CompanyChatResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('company-chats', $query);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("company-chats/{$uuid}", $query);
    }

    public function messages(string $uuid, array $query = []): array
    {
        return $this->http->get("company-chats/{$uuid}/messages", $query);
    }
}
