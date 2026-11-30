<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class PageResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('pages', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('pages', $data);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("pages/{$uuid}", $query);
    }

    public function update(string $uuid, array $data = []): array
    {
        return $this->http->put("pages/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("pages/{$uuid}", $data);
    }

    public function duplicate(string $uuid, array $data = []): array
    {
        return $this->http->post("pages/{$uuid}/duplicate", $data);
    }

    public function publish(string $uuid, array $data = []): array
    {
        return $this->http->post("pages/{$uuid}/publish", $data);
    }

    public function unpublish(string $uuid, array $data = []): array
    {
        return $this->http->post("pages/{$uuid}/unpublish", $data);
    }

    public function discardDraft(string $uuid, array $data = []): array
    {
        return $this->http->post("pages/{$uuid}/discard-draft", $data);
    }

    public function preview(string $uuid, array $data = []): array
    {
        return $this->http->post("pages/{$uuid}/preview", $data);
    }
}
