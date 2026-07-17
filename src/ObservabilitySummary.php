<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ObservabilitySummary
{
    public int $anomalyEvents;
    public mixed $avgLatencyMs = null;
    public array $byStatus;
    public mixed $errorRate = null;
    public int $errorRequests;
    public mixed $gatewayId = null;
    public mixed $p95LatencyMs = null;
    public string $tenantId;
    public int $totalRequests;
    public ?bool $truncated = null;
    public string $windowEnd;
    public int $windowHours;
    public string $windowStart;
}
