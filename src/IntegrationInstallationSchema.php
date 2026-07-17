<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class IntegrationInstallationSchema
{
    public ?array $config = null;
    public mixed $createdAt = null;
    public mixed $gatewayId = null;
    public string $id;
    public mixed $installState = null;
    public mixed $installedAt = null;
    public mixed $installedBy = null;
    public mixed $lastSyncAt = null;
    public mixed $lastSyncId = null;
    public ?array $lastSyncMetadata = null;
    public mixed $lastSyncStatus = null;
    public ?array $metadata = null;
    public mixed $name = null;
    public mixed $nextSyncAt = null;
    public mixed $scope = null;
    public mixed $secretsRef = null;
    public string $slug;
    public mixed $status = null;
    public ?array $syncHistory = null;
    public mixed $syncRequestedAt = null;
    public mixed $syncRequestedBy = null;
    public ?array $syncRequestedMetadata = null;
    public mixed $syncRequestedReason = null;
    public ?IntegrationSyncStatusSchema $syncStatus = null;
    public mixed $tenantId = null;
    public mixed $updatedAt = null;
    public mixed $workspaceId = null;
}
