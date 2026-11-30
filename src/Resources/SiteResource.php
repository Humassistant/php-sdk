<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class SiteResource extends Resource
{
    public function layouts(array $query = []): array
    {
        return $this->http->get('site-layouts', $query);
    }

    public function get(array $query = []): array
    {
        return $this->http->get('sites', $query);
    }

    public function create(array $data): array
    {
        return $this->http->post('sites', $data);
    }

    public function update(array $data): array
    {
        return $this->http->put('sites', $data);
    }

    public function setLayout(array $data): array
    {
        return $this->http->put('sites/layout', $data);
    }

    public function publish(array $data = []): array
    {
        return $this->http->post('sites/publish', $data);
    }
}
