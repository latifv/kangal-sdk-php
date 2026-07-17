<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PluginPackageManifestInput
{
    public ?string $apiVersion = null;
    public mixed $artifact = null;
    public ?PluginPackageCompatibility $compatibility = null;
    public ?array $configSchema = null;
    public ?string $description = null;
    public string $digest;
    public string $entrypoint;
    public ?string $kind = null;
    public string $name;
    public mixed $signature = null;
    public mixed $signer = null;
    public string $title;
    public string $version;
}
