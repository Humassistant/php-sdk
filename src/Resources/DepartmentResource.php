<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class DepartmentResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('departments', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('departments', $data);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("departments/{$uuid}", $query);
    }

    public function update(string $uuid, array $data = []): array
    {
        return $this->http->put("departments/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("departments/{$uuid}", $data);
    }

    public function syncUsers(string $uuid, array $data): array
    {
        return $this->http->post("departments/{$uuid}/users", $data);
    }
}
