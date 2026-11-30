<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class ContentAgentResource extends Resource
{
    public function session(string $pageUuid, array $query = []): array
    {
        return $this->http->get("advanced-ai/content-agent/pages/{$pageUuid}/session", $query);
    }

    public function messages(string $pageUuid, array $query = []): array
    {
        return $this->http->get("advanced-ai/content-agent/pages/{$pageUuid}/messages", $query);
    }

    public function sendMessage(string $pageUuid, array $data): array
    {
        return $this->http->post("advanced-ai/content-agent/pages/{$pageUuid}/messages", $data);
    }
}
