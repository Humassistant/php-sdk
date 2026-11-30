<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class SocialPostResource extends Resource
{
    public function channels(array $query = []): array
    {
        return $this->http->get('social/channels', $query);
    }

    public function summary(array $query = []): array
    {
        return $this->http->get('social/posts/summary', $query);
    }

    public function list(array $query = []): array
    {
        return $this->http->get('social/posts', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('social/posts', $data);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("social/posts/{$uuid}", $query);
    }

    public function update(string $uuid, array $data): array
    {
        return $this->http->put("social/posts/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("social/posts/{$uuid}", $data);
    }

    public function schedule(string $uuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/schedule", $data);
    }

    public function publishNow(string $uuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/publish-now", $data);
    }

    public function reject(string $uuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/reject", $data);
    }

    public function unschedule(string $uuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/unschedule", $data);
    }

    public function reschedule(string $uuid, array $data): array
    {
        return $this->http->post("social/posts/{$uuid}/reschedule", $data);
    }

    public function duplicate(string $uuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/duplicate", $data);
    }

    public function retryTarget(string $uuid, string $targetUuid, array $data = []): array
    {
        return $this->http->post("social/posts/{$uuid}/targets/{$targetUuid}/retry", $data);
    }
}
