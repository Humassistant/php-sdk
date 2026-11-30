<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class TaskResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('tasks', $query);
    }

    public function counts(array $query = []): array
    {
        return $this->http->get('tasks/counts', $query);
    }

    public function assignees(array $query = []): array
    {
        return $this->http->get('tasks/assignees', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('tasks', $data);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("tasks/{$uuid}", $query);
    }

    public function update(string $uuid, array $data = []): array
    {
        return $this->http->put("tasks/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("tasks/{$uuid}", $data);
    }

    public function addComment(string $uuid, array $data): array
    {
        return $this->http->post("tasks/{$uuid}/comments", $data);
    }

    public function deleteComment(string $uuid, string $commentUuid, array $data = []): array
    {
        return $this->http->delete("tasks/{$uuid}/comments/{$commentUuid}", $data);
    }
}
