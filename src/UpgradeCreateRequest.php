<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class UpgradeCreateRequest
{
    public ?array $components = null;
    public mixed $gatewayId = null;
    public ?int $maxUnavailable = null;
    public ?array $metadata = null;
    public mixed $name = null;
    public mixed $sourceVersion = null;
    public ?array $steps = null;
    public ?string $strategy = null;
    public string $targetVersion;
    public mixed $tenantId = null;
}
