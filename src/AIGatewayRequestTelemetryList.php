<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AIGatewayRequestTelemetryList
{
    public string $gatewayId;
    public ?array $items = null;
    public ?int $retentionHours = null;
    public string $tenantId;
    public ?int $total = null;
    public ?bool $truncated = null;
    public string $windowEnd;
    public int $windowHours;
    public string $windowStart;
}
