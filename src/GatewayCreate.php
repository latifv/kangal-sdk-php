<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayCreate
{
    public ?DeploymentProfile $deploymentProfile = null;
    public mixed $description = null;
    public ?array $labels = null;
    public string $name;
    public ?string $planCode = null;
    public string $tenantId;
}
