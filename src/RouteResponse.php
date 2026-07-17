<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class RouteResponse
{
    public string $gatewayId;
    public ?array $headers = null;
    public ?array $hosts = null;
    public string $id;
    public ?array $labels = null;
    public ?array $methods = null;
    public mixed $name = null;
    public string $path;
    public ?string $pathType = null;
    public ?array $plugins = null;
    public ?bool $preserveHost = null;
    public ?int $priority = null;
    public ?array $queryParams = null;
    public mixed $serviceId = null;
    public mixed $serviceName = null;
    public ?array $snis = null;
    public ?bool $stripPath = null;
    public string $tenantId;
    public mixed $upstream = null;
}
