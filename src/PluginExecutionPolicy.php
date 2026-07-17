<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PluginExecutionPolicy
{
    public ?string $failureMode = null;
    public ?int $failureThreshold = null;
    public ?array $hookTimeoutsMs = null;
    public ?int $maxConcurrency = null;
    public ?int $recoveryTimeoutMs = null;
    public ?int $timeoutMs = null;
}
