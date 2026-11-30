<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class OrganizationResource extends Resource
{
    /**
     * Get all organizations for the authenticated user.
     */
    public function list(): array
    {
        return $this->http->get('organizations');
    }

    /**
     * Create a new organization.
     */
    public function create(array $data): array
    {
        return $this->http->post('organizations', $data);
    }

    /**
     * Show a specific organization.
     */
    public function get(string $uuid): array
    {
        return $this->http->get("organizations/{$uuid}");
    }

    /**
     * Update an organization.
     */
    public function update(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}", $data);
    }

    /**
     * Delete an organization.
     */
    public function delete(string $uuid): array
    {
        return $this->http->delete("organizations/{$uuid}");
    }

    /**
     * Transfer organization ownership.
     */
    public function transferOwnership(string $uuid, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/transfer-ownership", $data);
    }

    /**
     * Get organization users.
     */
    public function users(string $uuid): array
    {
        return $this->http->get("organizations/{$uuid}/users");
    }

    /**
     * Add a user to an organization.
     */
    public function addUser(string $uuid, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/users", $data);
    }

    /**
     * Update a user's role and permissions.
     */
    public function updateUser(string $uuid, string $userUuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/users/{$userUuid}", $data);
    }

    /**
     * Remove a user from organization.
     */
    public function removeUser(string $uuid, string $userUuid): array
    {
        return $this->http->delete("organizations/{$uuid}/users/{$userUuid}");
    }

    /**
     * Get organization statistics.
     */
    public function stats(string $uuid): array
    {
        return $this->http->get("organizations/{$uuid}/stats");
    }

    /**
     * Update organization branding.
     */
    public function updateBranding(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/branding", $data);
    }

    /**
     * Upload organization avatar.
     */
    public function uploadAvatar(string $uuid, string $filePath): array
    {
        return $this->http->upload("organizations/{$uuid}/avatar", $filePath, 'avatar');
    }

    /**
     * Delete organization avatar.
     */
    public function deleteAvatar(string $uuid): array
    {
        return $this->http->delete("organizations/{$uuid}/avatar");
    }

    // --- Subscription ---

    /**
     * Get organization subscription details.
     */
    public function subscription(string $uuid): array
    {
        return $this->http->get("organizations/{$uuid}/subscription");
    }

    /**
     * Create trial for organization.
     */
    public function createTrial(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/trial", $data);
    }

    /**
     * Create checkout session.
     */
    public function createCheckout(string $uuid, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/checkout", $data);
    }

    /**
     * Cancel organization subscription.
     */
    public function cancelSubscription(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/cancel", $data);
    }

    /**
     * Resume cancelled subscription.
     */
    public function resumeSubscription(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/resume", $data);
    }

    /**
     * Change subscription plan.
     */
    public function changePlan(string $uuid, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/change-plan", $data);
    }

    // --- Transactions ---

    /**
     * Get all transactions for an organization.
     */
    public function transactions(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/transactions", $query);
    }

    /**
     * Get a specific transaction.
     */
    public function transaction(string $uuid, string $transactionUuid): array
    {
        return $this->http->get("organizations/{$uuid}/transactions/{$transactionUuid}");
    }

    /**
     * Get payment URL for a transaction.
     */
    public function transactionPaymentUrl(string $uuid, string $transactionUuid): array
    {
        return $this->http->get("organizations/{$uuid}/transactions/{$transactionUuid}/payment-url");
    }

    /**
     * Get invoice URL for a transaction.
     */
    public function transactionInvoice(string $uuid, string $transactionUuid): array
    {
        return $this->http->get("organizations/{$uuid}/transactions/{$transactionUuid}/invoice");
    }

    public function setWordpressSite(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/wordpress-site", $data);
    }

    public function removeWordpressSite(string $uuid, array $data = []): array
    {
        return $this->http->delete("organizations/{$uuid}/wordpress-site", $data);
    }

    public function permissionCatalog(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/permission-catalog", $query);
    }

    public function metrics(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/metrics", $query);
    }

    public function marketingOccasions(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/marketing-occasions", $query);
    }

    public function createMarketingOccasion(string $uuid, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/marketing-occasions", $data);
    }

    public function toggleMarketingOccasion(string $uuid, string $key, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/marketing-occasions/catalog/{$key}", $data);
    }

    public function updateMarketingOccasion(string $uuid, string $occasion, array $data): array
    {
        return $this->http->patch("organizations/{$uuid}/marketing-occasions/{$occasion}", $data);
    }

    public function deleteMarketingOccasion(string $uuid, string $occasion, array $data = []): array
    {
        return $this->http->delete("organizations/{$uuid}/marketing-occasions/{$occasion}", $data);
    }

    public function marketingDocuments(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/marketing-documents", $query);
    }

    public function createMarketingDocument(string $uuid, array $data, ?string $filePath = null): array
    {
        if ($filePath !== null) {
            return $this->http->upload("organizations/{$uuid}/marketing-documents", $filePath, 'file', $data);
        }
        return $this->http->post("organizations/{$uuid}/marketing-documents", $data);
    }

    public function updateMarketingDocument(string $uuid, string $doc, array $data): array
    {
        return $this->http->patch("organizations/{$uuid}/marketing-documents/{$doc}", $data);
    }

    public function deleteMarketingDocument(string $uuid, string $doc, array $data = []): array
    {
        return $this->http->delete("organizations/{$uuid}/marketing-documents/{$doc}", $data);
    }

    public function reindexMarketingDocument(string $uuid, string $doc, array $data): array
    {
        return $this->http->post("organizations/{$uuid}/marketing-documents/{$doc}/reindex", $data);
    }

    public function marketingProfile(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/marketing-profile", $query);
    }

    public function updateMarketingProfile(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/marketing-profile", $data);
    }

    public function readMarketingWebsite(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/marketing-profile/read-website", $data);
    }

    public function discardMarketingProposal(string $uuid, array $data = []): array
    {
        return $this->http->delete("organizations/{$uuid}/marketing-profile/proposal", $data);
    }

    public function updateBrandProtection(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/brand-protection", $data);
    }

    public function updateInboxSettings(string $uuid, array $data = []): array
    {
        return $this->http->put("organizations/{$uuid}/inbox-settings", $data);
    }

    public function pagesDomain(string $uuid, array $query = []): array
    {
        return $this->http->get("organizations/{$uuid}/pages-domain", $query);
    }

    public function setPagesDomain(string $uuid, array $data): array
    {
        return $this->http->put("organizations/{$uuid}/pages-domain", $data);
    }

    public function removePagesDomain(string $uuid, array $data = []): array
    {
        return $this->http->delete("organizations/{$uuid}/pages-domain", $data);
    }

    public function verifyPagesDomain(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/pages-domain/verify", $data);
    }

    public function billingPortal(string $uuid, array $data = []): array
    {
        return $this->http->post("organizations/{$uuid}/subscription/billing-portal", $data);
    }
}
