<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ObservabilityEvent
{
    public mixed $consumerId = null;
    public string $eventId;
    public string $eventType;
    public string $expiresAt;
    public mixed $gatewayId = null;
    public string $id;
    public ?bool $immutable = null;
    public float $latencyMs;
    public mixed $method = null;
    public string $outcome;
    public mixed $parentSpanId = null;
    public string $requestId;
    public int $retentionHours;
    public mixed $routeId = null;
    public mixed $routePath = null;
    public ?int $schemaVersion = null;
    public mixed $serviceId = null;
    public mixed $spanId = null;
    public int $statusCode;
    public string $tenantId;
    public string $timestamp;
    public mixed $traceId = null;
    public mixed $workspaceId = null;
}
