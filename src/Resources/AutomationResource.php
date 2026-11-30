<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class AutomationResource extends Resource
{
    public function catalog(array $query = []): array
    {
        return $this->http->get('automations/catalog', $query);
    }

    public function save(array $data): array
    {
        return $this->http->post('automations', $data);
    }

    public function update(string $uuid, array $data): array
    {
        return $this->http->patch("automations/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("automations/{$uuid}", $data);
    }

    public function runs(string $uuid, array $query = []): array
    {
        return $this->http->get("automations/{$uuid}/runs", $query);
    }
}
