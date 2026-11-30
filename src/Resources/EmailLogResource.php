<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class EmailLogResource extends Resource
{
    public function list(array $query = []): array
    {
        return $this->http->get('email-logs', $query);
    }

    public function summary(array $query = []): array
    {
        return $this->http->get('email-logs/summary', $query);
    }

    public function export(array $query = []): string
    {
        return $this->http->download('email-logs/export', $query);
    }
}
