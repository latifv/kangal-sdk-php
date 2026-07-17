<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PluginBase
{
    public ?array $config = null;
    public mixed $consumerGroup = null;
    public mixed $consumerGroupId = null;
    public mixed $consumerId = null;
    public ?bool $enabled = null;
    public ?PluginExecutionPolicy $execution = null;
    public mixed $gatewayId = null;
    public ?array $labels = null;
    public string $name;
    public ?int $priority = null;
    public mixed $routeId = null;
    public mixed $routeName = null;
    public mixed $scope = null;
    public mixed $serviceId = null;
    public mixed $serviceName = null;
    public mixed $tenantId = null;
    public ?string $trigger = null;
    public mixed $workspaceId = null;
}
