<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayDRPolicyResponse
{
    public ?bool $automaticFailover = null;
    public string $createdAt;
    public ?int $evidenceMaxAgeSeconds = null;
    public array $failoverOrder;
    public string $federationId;
    public string $gatewayId;
    public ?int $maxReplicationLagSeconds = null;
    public ?string $mode = null;
    public string $primaryRegionId;
    public ?bool $requireCaughtUpReplication = null;
    public ?bool $requireHealthyTarget = null;
    public int $revision;
    public mixed $tenantId = null;
    public string $updatedAt;
    public string $updatedBy;
}
