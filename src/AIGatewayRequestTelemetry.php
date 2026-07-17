<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AIGatewayRequestTelemetry
{
    public ?float $billedCostUsd = null;
    public ?bool $cacheHit = null;
    public ?float $cacheSavingsUsd = null;
    public ?int $completionTokens = null;
    public mixed $consumerId = null;
    public mixed $errorType = null;
    public ?float $estimatedCostUsd = null;
    public ?string $failureDomain = null;
    public ?bool $fallbackUsed = null;
    public string $gatewayId;
    public string $id;
    public mixed $latencyMs = null;
    public mixed $model = null;
    public string $outcome;
    public ?int $promptTokens = null;
    public string $provider;
    public ?array $providerAttempts = null;
    public mixed $requestId = null;
    public mixed $routeId = null;
    public mixed $routePath = null;
    public int $statusCode;
    public mixed $streamCompleted = null;
    public string $tenantId;
    public string $timestamp;
    public ?int $totalTokens = null;
}
