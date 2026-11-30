<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class DashboardResource extends Resource
{

    /**
     * Get recent activity feed.
     */
    public function recentActivity(array $query = []): array
    {
        return $this->http->get('dashboard/recent-activity', $query);
    }

    public function setup(array $query = []): array
    {
        return $this->http->get('dashboard/setup', $query);
    }
}
