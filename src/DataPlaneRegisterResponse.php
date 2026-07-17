<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneRegisterResponse
{
    public ?array $capabilities = null;
    public mixed $clientCertLastVerifiedAt = null;
    public mixed $clientCertSha256 = null;
    public mixed $clientCertSubject = null;
    public mixed $configSyncStatus = null;
    public mixed $createdAt = null;
    public mixed $currentConfigVersion = null;
    public mixed $desiredConfigVersion = null;
    public string $gatewayId;
    public mixed $hostname = null;
    public string $id;
    public ?array $labels = null;
    public mixed $lastConfigPullAt = null;
    public mixed $lastConfigSyncAt = null;
    public mixed $lastHeartbeatAt = null;
    public mixed $lastSeenAt = null;
    public ?array $lastTelemetry = null;
    public mixed $name = null;
    public string $nodeId;
    public mixed $nodeToken = null;
    public mixed $nodeTokenIssuedAt = null;
    public mixed $nodeTokenLastUsedAt = null;
    public ?int $partialSyncFailures = null;
    public ?string $status = null;
    public string $tenantId;
    public mixed $updatedAt = null;
    public mixed $version = null;
}
