<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class IntegrationSyncAnalyticsResponse
{
    public mixed $averageDurationMs = null;
    public ?int $configurationRequiredCount = null;
    public ?int $durationSampleCount = null;
    public ?int $errorCount = null;
    public mixed $gatewayId = null;
    public ?int $integrationCount = null;
    public mixed $lastSyncAt = null;
    public ?int $otherCount = null;
    public ?int $outcomeUncertainCount = null;
    public mixed $p95DurationMs = null;
    public ?int $rateLimitedCount = null;
    public ?array $recentHistory = null;
    public ?int $successCount = null;
    public mixed $successRate = null;
    public string $tenantId;
    public ?int $totalSyncs = null;
    public mixed $workspaceId = null;
}
