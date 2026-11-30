<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class InstanceResource extends Resource
{
    public function health(array $query = []): array
    {
        return $this->http->get('health', $query);
    }

    public function branding(array $query = []): array
    {
        return $this->http->get('branding', $query);
    }
}
