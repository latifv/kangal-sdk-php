<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AIGatewayLiveTelemetryPage
{
    public ?bool $backpressure = null;
    public ?bool $cursorExpired = null;
    public ?bool $gapDetected = null;
    public string $gatewayId;
    public ?bool $hasMore = null;
    public ?array $items = null;
    public string $nextCursor;
    public ?int $pollAfterMs = null;
    public ?int $retentionHours = null;
    public string $tenantId;
}
