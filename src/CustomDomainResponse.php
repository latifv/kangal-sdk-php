<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class CustomDomainResponse
{
    public ?array $acmeConfig = null;
    public string $acmeProvider;
    public mixed $certificateExpiresAt = null;
    public mixed $certificateId = null;
    public mixed $challengeExpiresAt = null;
    public string $challengeRecordName;
    public ?string $challengeType = null;
    public mixed $challengeValue = null;
    public ?int $challengeVersion = null;
    public mixed $createdAt = null;
    public ?array $dnsCredentials = null;
    public string $dnsProvider;
    public ?array $dnsProviderConfig = null;
    public bool $dryRun;
    public mixed $expiryAlert = null;
    public string $gatewayId;
    public string $hostname;
    public string $id;
    public mixed $lastError = null;
    public mixed $previousCertificateId = null;
    public mixed $renewAt = null;
    public mixed $sniId = null;
    public string $status;
    public string $target;
    public string $tenantId;
    public mixed $updatedAt = null;
    public mixed $verifiedAt = null;
}
