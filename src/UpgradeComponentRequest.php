<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class UpgradeComponentRequest
{
    public string $componentId;
    public string $componentType;
    public mixed $drainTimeoutSeconds = null;
    public ?array $metadata = null;
    public mixed $version = null;
}
