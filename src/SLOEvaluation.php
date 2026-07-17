<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class SLOEvaluation
{
    public ?int $badEvents = null;
    public mixed $burnRate = null;
    public mixed $errorBudgetConsumedPercent = null;
    public float $errorBudgetPercent;
    public string $evaluatedAt;
    public ?int $goodEvents = null;
    public mixed $observedPercent = null;
    public string $source;
    public string $state;
    public ?int $totalEvents = null;
    public string $windowEnd;
    public string $windowStart;
}
