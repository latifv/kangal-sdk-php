<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class CustomDomainCreateRequest
{
    public ?array $acmeConfig = null;
    public ?string $acmeProvider = null;
    public ?array $dnsCredentials = null;
    public ?string $dnsProvider = null;
    public ?array $dnsProviderConfig = null;
    public ?bool $dryRun = null;
    public string $hostname;
    public ?string $target = null;
    public mixed $tenantId = null;
}
