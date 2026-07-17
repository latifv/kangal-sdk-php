<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ProtocolOperationResponse
{
    public string $createdAt;
    public float $durationMs;
    public mixed $errorType = null;
    public string $gatewayId;
    public string $id;
    public string $method;
    public string $outcome;
    public string $principalId;
    public string $protocol;
    public ?int $requestBytes = null;
    public mixed $requestId = null;
    public string $resourceId;
    public ?int $responseBytes = null;
    public int $statusCode;
    public mixed $taskId = null;
    public string $tenantId;
    public string $traceId;
    public ?array $usage = null;
}
