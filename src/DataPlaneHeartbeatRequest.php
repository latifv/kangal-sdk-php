<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneHeartbeatRequest
{
    public mixed $currentConfigVersion = null;
    public ?string $status = null;
    public ?array $telemetry = null;
    public string $tenantId;
}
