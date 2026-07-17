<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class TargetResponse
{
    public ?int $activeFailureCount = null;
    public ?int $activeSuccessCount = null;
    public ?int $failureCount = null;
    public ?array $health = null;
    public ?string $healthStatus = null;
    public string $id;
    public mixed $latencyMs = null;
    public string $name;
    public ?int $passiveFailureCount = null;
    public ?string $status = null;
    public mixed $target = null;
    public string $upstreamId;
}
