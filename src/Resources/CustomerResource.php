<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class CustomerResource extends Resource
{
    /**
     * Get all customers with filtering and pagination.
     */
    public function list(array $query = []): array
    {
        return $this->http->get('customers', $query);
    }

    /**
     * Create a new customer.
     */
    public function create(array $data): array
    {
        return $this->http->post('customers', $data);
    }

    /**
     * Get customer by UUID.
     */
    public function get(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/{$uuid}", $query);
    }

    /**
     * Update customer.
     */
    public function update(string $uuid, array $data): array
    {
        return $this->http->put("customers/{$uuid}", $data);
    }

    /**
     * Delete customer.
     */
    public function delete(string $uuid): array
    {
        return $this->http->delete("customers/{$uuid}");
    }

    /**
     * Get customer segments.
     */
    public function segments(): array
    {
        return $this->http->get('customers/segments');
    }

    /**
     * Get customer statistics.
     */
    public function statistics(array $query = []): array
    {
        return $this->http->get('customers/statistics', $query);
    }

    /**
     * Merge two customers into one.
     */
    public function merge(string $sourceUuid, array $data): array
    {
        return $this->http->post("customers/{$sourceUuid}/merge", $data);
    }

    /**
     * Get customer timeline.
     */
    public function timeline(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/{$uuid}/timeline", $query);
    }

    /**
     * Get customer events.
     */
    public function events(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/{$uuid}/events", $query);
    }

    /**
     * Store a customer event.
     */
    public function storeEvent(string $uuid, array $data): array
    {
        return $this->http->post("customers/{$uuid}/events", $data);
    }

    /**
     * Add a tag to a customer.
     */
    public function addTag(string $uuid, array $data): array
    {
        return $this->http->post("customers/{$uuid}/tags", $data);
    }

    /**
     * Remove a tag from a customer.
     */
    public function removeTag(string $uuid, string $tagUuid): array
    {
        return $this->http->delete("customers/{$uuid}/tags/{$tagUuid}");
    }

    // --- Import ---

    /**
     * Download import template CSV.
     */
    public function importTemplate(string $format = 'csv'): string
    {
        return $this->http->download('customers/import/template', ['format' => $format]);
    }

    /**
     * Preview import data from uploaded CSV/TSV.
     */
    public function importPreview(string $filePath, array $data): array
    {
        return $this->http->upload('customers/import/preview', $filePath, 'file', $data);
    }

    /**
     * Execute the import.
     */
    public function importExecute(string $filePath, array $data): array
    {
        return $this->http->upload('customers/import/execute', $filePath, 'file', $data);
    }

    public function bulkDelete(array $data): array
    {
        return $this->http->post('customers/bulk-delete', $data);
    }

    public function deletionPreview(array $data): array
    {
        return $this->http->post('customers/deletion-preview', $data);
    }

    public function importHistory(array $query = []): array
    {
        return $this->http->get('customers/import/history', $query);
    }

    public function importRows(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/import/history/{$uuid}/rows", $query);
    }

    public function getImport(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/import/history/{$uuid}", $query);
    }

    public function issues(array $query = []): array
    {
        return $this->http->get('customers/issues', $query);
    }

    public function resolveIssues(array $data): array
    {
        return $this->http->post('customers/issues/resolve', $data);
    }

    public function resetEmailBounce(string $uuid, array $data = []): array
    {
        return $this->http->post("customers/{$uuid}/email-bounce/reset", $data);
    }

    public function notes(string $uuid, array $query = []): array
    {
        return $this->http->get("customers/{$uuid}/notes", $query);
    }

    public function createNote(string $uuid, array $data): array
    {
        return $this->http->post("customers/{$uuid}/notes", $data);
    }

    public function updateNote(string $uuid, string $noteUuid, array $data): array
    {
        return $this->http->put("customers/{$uuid}/notes/{$noteUuid}", $data);
    }

    public function deleteNote(string $uuid, string $noteUuid, array $data = []): array
    {
        return $this->http->delete("customers/{$uuid}/notes/{$noteUuid}", $data);
    }
}
