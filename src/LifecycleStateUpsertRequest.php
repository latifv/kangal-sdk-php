<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class LifecycleStateUpsertRequest
{
    public string $componentId;
    public string $componentType;
    public mixed $gatewayId = null;
    public ?string $health = null;
    public mixed $message = null;
    public ?array $metadata = null;
    public string $state;
    public mixed $tenantId = null;
    public mixed $version = null;
}
