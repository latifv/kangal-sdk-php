<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AIGatewayTelemetrySummary
{
    public mixed $availability = null;
    public mixed $avgLatencyMs = null;
    public mixed $cacheHitRate = null;
    public ?int $cacheHits = null;
    public ?float $cacheSavingsUsd = null;
    public ?int $cachedTokensTotal = null;
    public ?float $costUsd = null;
    public ?int $failures = null;
    public mixed $fallbackRate = null;
    public ?int $fallbacks = null;
    public string $gatewayId;
    public ?bool $hasData = null;
    public mixed $p95LatencyMs = null;
    public ?int $providerCalls = null;
    public ?array $providers = null;
    public ?int $requests = null;
    public ?int $retentionHours = null;
    public ?int $successes = null;
    public string $tenantId;
    public ?int $tokensTotal = null;
    public ?bool $truncated = null;
    public string $windowEnd;
    public int $windowHours;
    public string $windowStart;
}
