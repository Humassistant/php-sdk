<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class MessageDraftResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('message-drafts', $query);
    }

    public function count(array $query = []): array
    {
        return $this->http->get('message-drafts/count', $query);
    }

    public function create(array $data = []): array
    {
        return $this->http->post('message-drafts', $data);
    }

    public function byCustomer(string $customerUuid, array $query = []): array
    {
        return $this->http->get("message-drafts/by-customer/{$customerUuid}", $query);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("message-drafts/{$uuid}", $query);
    }

    public function update(string $uuid, array $data = []): array
    {
        return $this->http->put("message-drafts/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("message-drafts/{$uuid}", $data);
    }

    public function send(string $uuid, array $data): array
    {
        return $this->http->post("message-drafts/{$uuid}/send", $data);
    }
}
