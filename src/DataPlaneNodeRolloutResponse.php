<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneNodeRolloutResponse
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
    public mixed $lastConfigAckAt = null;
    public mixed $lastConfigAckStatus = null;
    public mixed $lastConfigNackAt = null;
    public ?array $lastConfigNackErrors = null;
    public mixed $lastConfigNackMessage = null;
    public mixed $lastConfigPullAt = null;
    public mixed $lastConfigSyncAt = null;
    public mixed $lastHeartbeatAt = null;
    public mixed $lastKnownGoodConfigAt = null;
    public mixed $lastKnownGoodConfigChecksum = null;
    public mixed $lastKnownGoodConfigVersion = null;
    public mixed $lastSeenAt = null;
    public ?array $lastTelemetry = null;
    public mixed $name = null;
    public string $nodeId;
    public mixed $nodeTokenIssuedAt = null;
    public mixed $nodeTokenLastUsedAt = null;
    public ?int $partialSyncFailures = null;
    public mixed $rolloutCompletedAt = null;
    public mixed $rolloutFailedAt = null;
    public mixed $rolloutId = null;
    public mixed $rolloutPausedAt = null;
    public mixed $rolloutReason = null;
    public mixed $rolloutStatus = null;
    public mixed $rolloutTargetChecksum = null;
    public mixed $rolloutTargetVersion = null;
    public mixed $rolloutWave = null;
    public ?string $status = null;
    public string $tenantId;
    public mixed $updatedAt = null;
    public mixed $version = null;
}
