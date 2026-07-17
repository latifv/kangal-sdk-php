<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ObservabilityLivePage
{
    public bool $backpressure;
    public bool $cursorExpired;
    public bool $gapDetected;
    public mixed $gatewayId = null;
    public bool $hasMore;
    public array $items;
    public string $nextCursor;
    public int $pollAfterMs;
    public int $retentionHours;
    public string $tenantId;
    public int $total;
}
