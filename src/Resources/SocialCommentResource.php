<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class SocialCommentResource extends Resource
{
    public function updateSettings(array $data): array
    {
        return $this->http->put('social/settings/comments', $data);
    }

    public function summary(array $query = []): array
    {
        return $this->http->get('social/comments/summary', $query);
    }

    public function list(array $query = []): array
    {
        return $this->http->get('social/comments', $query);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("social/comments/{$uuid}", $query);
    }

    public function reply(string $uuid, array $data): array
    {
        return $this->http->post("social/comments/{$uuid}/reply", $data);
    }

    public function retry(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/retry", $data);
    }

    public function hide(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/hide", $data);
    }

    public function unhide(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/unhide", $data);
    }

    public function handle(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/handle", $data);
    }

    public function reopen(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/reopen", $data);
    }

    public function approve(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/approve", $data);
    }

    public function reject(string $uuid, array $data = []): array
    {
        return $this->http->post("social/comments/{$uuid}/reject", $data);
    }
}
