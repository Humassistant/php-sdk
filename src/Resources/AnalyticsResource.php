<?php

declare(strict_types=1);

namespace Humassistant\Sdk\Resources;

class AnalyticsResource extends Resource
{
    // --- Chatbot Analytics ---

    public function userMessageClusters(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/user-message-clusters", $query);
    }

    public function sentimentOverview(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/sentiment/overview", $query);
    }

    public function sentimentTimeline(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/sentiment/timeline", $query);
    }

    public function topPositiveMessages(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/sentiment/top-positive", $query);
    }

    public function topNegativeMessages(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/sentiment/top-negative", $query);
    }

    public function messageVolume(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/message-volume", $query);
    }

    public function responseTimes(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/response-times", $query);
    }

    public function messageStats(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/message-stats", $query);
    }

    public function activityHeatmap(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/activity-heatmap", $query);
    }

    public function threadSources(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/thread-sources", $query);
    }

    public function threadDuration(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/thread-duration", $query);
    }

    public function threadLifecycle(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/thread-lifecycle", $query);
    }

    public function operatorTransfers(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/operator-transfers", $query);
    }

    public function threadClosure(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/thread-closure", $query);
    }

    public function utmAttribution(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/utm-attribution", $query);
    }

    public function performanceOverview(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/performance-overview", $query);
    }

    public function approvalMetrics(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/approval-metrics", $query);
    }

    public function roleDistribution(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/role-distribution", $query);
    }

    public function customerStats(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/customer-stats", $query);
    }

    public function topCustomers(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/top-customers", $query);
    }

    public function customerRetention(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/customer-retention", $query);
    }

    public function contentUsage(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/content-usage", $query);
    }

    public function contentGaps(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/content-gaps", $query);
    }

    public function peakTimes(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/peak-times", $query);
    }

    public function trends(string $chatbotUuid, array $query = []): array
    {
        return $this->http->get("analytics/chatbots/{$chatbotUuid}/trends", $query);
    }

    // --- Channel Analytics ---

    public function channelsOverview(array $query = []): array
    {
        return $this->http->get('analytics/channels/overview', $query);
    }

    public function channelInstances(string $channelType, array $query = []): array
    {
        return $this->http->get("analytics/channels/{$channelType}/instances", $query);
    }

    public function channelResponseTime(array $query = []): array
    {
        return $this->http->get('analytics/channels/response-time', $query);
    }

    public function channelMessageStats(array $query = []): array
    {
        return $this->http->get('analytics/channels/message-stats', $query);
    }

    public function channelActivityHeatmap(array $query = []): array
    {
        return $this->http->get('analytics/channels/activity-heatmap', $query);
    }

    public function channelMessageClusters(array $query = []): array
    {
        return $this->http->get('analytics/channels/message-clusters', $query);
    }

    public function channelMessageVolume(array $query = []): array
    {
        return $this->http->get('analytics/channels/message-volume', $query);
    }

    // --- Campaign Analytics ---

    public function campaignOverview(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/overview', $query);
    }

    public function campaignTimeline(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/timeline', $query);
    }

    public function campaignTop(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/top', $query);
    }

    public function campaignChannelComparison(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/channel-comparison', $query);
    }

    public function campaignSendStatus(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/send-status', $query);
    }

    public function campaignBounceTrends(array $query = []): array
    {
        return $this->http->get('analytics/campaigns/bounce-trends', $query);
    }

    public function channelOperators(array $query = []): array
    {
        return $this->http->get('analytics/channels/operators', $query);
    }

    public function channelThreadDurationStats(array $query = []): array
    {
        return $this->http->get('analytics/channels/thread-duration', $query);
    }

    public function channelThreadLifecycle(array $query = []): array
    {
        return $this->http->get('analytics/channels/thread-lifecycle', $query);
    }

    public function channelOperatorTransfers(array $query = []): array
    {
        return $this->http->get('analytics/channels/operator-transfers', $query);
    }

    public function channelThreadClosureStats(array $query = []): array
    {
        return $this->http->get('analytics/channels/thread-closure', $query);
    }

    public function channelUtmAttribution(array $query = []): array
    {
        return $this->http->get('analytics/channels/utm-attribution', $query);
    }

    public function channelThreadSources(array $query = []): array
    {
        return $this->http->get('analytics/channels/thread-sources', $query);
    }

    public function channelPerformanceOverview(array $query = []): array
    {
        return $this->http->get('analytics/channels/performance-overview', $query);
    }

    public function channelApprovalMetrics(array $query = []): array
    {
        return $this->http->get('analytics/channels/approval-metrics', $query);
    }

    public function channelRoleDistribution(array $query = []): array
    {
        return $this->http->get('analytics/channels/role-distribution', $query);
    }

    public function channelCustomerStats(array $query = []): array
    {
        return $this->http->get('analytics/channels/customer-stats', $query);
    }

    public function channelCustomerRetention(array $query = []): array
    {
        return $this->http->get('analytics/channels/customer-retention', $query);
    }

    public function channelTopCustomers(array $query = []): array
    {
        return $this->http->get('analytics/channels/top-customers', $query);
    }

    public function channelSentimentOverview(array $query = []): array
    {
        return $this->http->get('analytics/channels/sentiment/overview', $query);
    }

    public function channelSentimentTimeline(array $query = []): array
    {
        return $this->http->get('analytics/channels/sentiment/timeline', $query);
    }

    public function channelTopSentimentMessages(array $query = []): array
    {
        return $this->http->get('analytics/channels/top-sentiment-messages', $query);
    }

    public function channelPeakTimes(array $query = []): array
    {
        return $this->http->get('analytics/channels/peak-times', $query);
    }

    public function channelTrends(array $query = []): array
    {
        return $this->http->get('analytics/channels/trends', $query);
    }

    public function channelContentEffectiveness(array $query = []): array
    {
        return $this->http->get('analytics/channels/content-effectiveness', $query);
    }

    public function channelContentGaps(array $query = []): array
    {
        return $this->http->get('analytics/channels/content-gaps', $query);
    }

    public function leadOverview(array $query = []): array
    {
        return $this->http->get('analytics/leads/overview', $query);
    }

    public function pageViewOverview(array $query = []): array
    {
        return $this->http->get('analytics/page-views/overview', $query);
    }

    public function pageViewTopPages(array $query = []): array
    {
        return $this->http->get('analytics/page-views/top-pages', $query);
    }

    public function pageViewTimeline(array $query = []): array
    {
        return $this->http->get('analytics/page-views/timeline', $query);
    }

    public function pageViewEntryPages(array $query = []): array
    {
        return $this->http->get('analytics/page-views/entry-pages', $query);
    }

    public function pageViewExitPages(array $query = []): array
    {
        return $this->http->get('analytics/page-views/exit-pages', $query);
    }

    public function pageViewReferrers(array $query = []): array
    {
        return $this->http->get('analytics/page-views/referrers', $query);
    }

    public function pageViewReferrerCategories(array $query = []): array
    {
        return $this->http->get('analytics/page-views/referrer-categories', $query);
    }

    public function pageViewCountries(array $query = []): array
    {
        return $this->http->get('analytics/page-views/countries', $query);
    }

    public function pageViewCities(array $query = []): array
    {
        return $this->http->get('analytics/page-views/cities', $query);
    }

    public function pageViewDevices(array $query = []): array
    {
        return $this->http->get('analytics/page-views/devices', $query);
    }

    public function pageViewBrowsers(array $query = []): array
    {
        return $this->http->get('analytics/page-views/browsers', $query);
    }

    public function pageViewOperatingSystems(array $query = []): array
    {
        return $this->http->get('analytics/page-views/operating-systems', $query);
    }

    public function pageViewLanguages(array $query = []): array
    {
        return $this->http->get('analytics/page-views/languages', $query);
    }

    public function socialOverview(array $query = []): array
    {
        return $this->http->get('analytics/social/overview', $query);
    }

    public function socialTimeline(array $query = []): array
    {
        return $this->http->get('analytics/social/timeline', $query);
    }

    public function socialTopPosts(array $query = []): array
    {
        return $this->http->get('analytics/social/top-posts', $query);
    }

    public function voiceCallMetrics(array $query = []): array
    {
        return $this->http->get('analytics/voice/call-metrics', $query);
    }
}
