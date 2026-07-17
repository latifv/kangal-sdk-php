<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AIGatewayProviderTelemetry
{
    public mixed $avgLatencyMs = null;
    public ?int $cacheHits = null;
    public ?float $cacheSavingsUsd = null;
    public ?int $cachedTokensTotal = null;
    public ?bool $configured = null;
    public ?float $costUsd = null;
    public mixed $errorRate = null;
    public ?int $failures = null;
    public ?int $fallbacks = null;
    public string $label;
    public mixed $lastErrorAt = null;
    public mixed $lastErrorType = null;
    public mixed $lastSeenAt = null;
    public mixed $p95LatencyMs = null;
    public string $provider;
    public ?int $providerCalls = null;
    public ?int $requests = null;
    public string $status;
    public string $statusReason;
    public ?int $tokensTotal = null;
}
