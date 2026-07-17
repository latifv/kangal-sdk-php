<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayDRPolicyUpsert
{
    public ?bool $automaticFailover = null;
    public ?int $evidenceMaxAgeSeconds = null;
    public array $failoverOrder;
    public string $federationId;
    public ?int $maxReplicationLagSeconds = null;
    public ?string $mode = null;
    public string $primaryRegionId;
    public ?bool $requireCaughtUpReplication = null;
    public ?bool $requireHealthyTarget = null;
    public mixed $tenantId = null;
}
