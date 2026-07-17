<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneHeartbeatResponse
{
    public bool $configAvailable;
    public string $desiredConfigVersion;
    public DataPlaneNodeResponse $node;
}
