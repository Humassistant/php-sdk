<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class StrategyResource extends Resource
{
    public function occasions(array $query = []): array
    {
        return $this->http->get('strategies/occasions', $query);
    }

    public function upcomingOccasions(array $query = []): array
    {
        return $this->http->get('strategies/upcoming-occasions', $query);
    }

    public function channels(array $query = []): array
    {
        return $this->http->get('strategies/channels', $query);
    }

    public function summary(array $query = []): array
    {
        return $this->http->get('strategies/summary', $query);
    }

    public function list(array $query = []): array
    {
        return $this->http->get('strategies', $query);
    }

    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("strategies/{$uuid}", $query);
    }

    public function approve(string $uuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/approve", $data);
    }

    public function requestItemChanges(string $uuid, string $itemUuid, array $data): array
    {
        return $this->http->post("strategies/{$uuid}/items/{$itemUuid}/request-changes", $data);
    }

    public function acceptItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/items/{$itemUuid}/accept", $data);
    }

    public function rejectItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/items/{$itemUuid}/reject", $data);
    }

    public function create(array $data): array
    {
        return $this->http->post('strategies', $data);
    }

    public function update(string $uuid, array $data): array
    {
        return $this->http->patch("strategies/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("strategies/{$uuid}", $data);
    }

    public function regenerate(string $uuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/regenerate", $data);
    }

    public function shift(string $uuid, array $data): array
    {
        return $this->http->post("strategies/{$uuid}/shift", $data);
    }

    public function refreshTexts(string $uuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/refresh-texts", $data);
    }

    public function conclude(string $uuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/conclude", $data);
    }

    public function updateItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->patch("strategies/{$uuid}/items/{$itemUuid}", $data);
    }

    public function deleteItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->delete("strategies/{$uuid}/items/{$itemUuid}", $data);
    }

    public function restoreItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/items/{$itemUuid}/restore", $data);
    }

    public function retryItem(string $uuid, string $itemUuid, array $data = []): array
    {
        return $this->http->post("strategies/{$uuid}/items/{$itemUuid}/retry", $data);
    }
}
