<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class IdentityProviderUpsert
{
    public ?string $defaultRole = null;
    public ?array $domains = null;
    public ?bool $enabled = null;
    public ?bool $jitProvisioning = null;
    public string $name;
    public mixed $oidcClientId = null;
    public mixed $oidcClientSecret = null;
    public mixed $oidcDiscoveryUrl = null;
    public mixed $oidcIssuer = null;
    public string $protocol;
    public mixed $samlEntityId = null;
    public mixed $samlSsoUrl = null;
    public mixed $samlX509Cert = null;
}
