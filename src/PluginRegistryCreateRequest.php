<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PluginRegistryCreateRequest
{
    public string $baseUrl;
    public ?PluginRegistryCredentials $credentials = null;
    public string $name;
    public mixed $tenantId = null;
    public ?array $trustedPublishers = null;
}
