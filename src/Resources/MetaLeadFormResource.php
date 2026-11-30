<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class MetaLeadFormResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('meta-lead-forms', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('meta-lead-forms', $data);
    }

    public function availableForms(string $pageUuid, array $query = []): array
    {
        return $this->http->get("meta-lead-forms/pages/{$pageUuid}/available", $query);
    }

    public function formFields(string $pageUuid, string $metaFormId, array $query = []): array
    {
        return $this->http->get("meta-lead-forms/pages/{$pageUuid}/form-fields/{$metaFormId}", $query);
    }

    public function mappingFields(string $uuid, array $query = []): array
    {
        return $this->http->get("meta-lead-forms/{$uuid}/mapping-fields", $query);
    }

    public function update(string $uuid, array $data): array
    {
        return $this->http->put("meta-lead-forms/{$uuid}", $data);
    }

    public function delete(string $uuid, array $data = []): array
    {
        return $this->http->delete("meta-lead-forms/{$uuid}", $data);
    }
}
