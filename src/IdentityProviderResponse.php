<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class IdentityProviderResponse
{
    public string $createdAt;
    public string $defaultRole;
    public array $domains;
    public bool $enabled;
    public string $id;
    public bool $jitProvisioning;
    public string $name;
    public mixed $oidcClientId = null;
    public ?bool $oidcClientSecretConfigured = null;
    public mixed $oidcDiscoveryUrl = null;
    public mixed $oidcIssuer = null;
    public string $protocol;
    public mixed $samlEntityId = null;
    public mixed $samlSsoUrl = null;
    public mixed $samlX509CertFingerprint = null;
    public string $status;
    public string $tenantId;
    public string $updatedAt;
}
