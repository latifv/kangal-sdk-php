<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayDRStatusResponse
{
    public ?array $blockers = null;
    public bool $configured;
    public mixed $desiredActiveRegionId = null;
    public mixed $effectiveActiveRegionId = null;
    public mixed $fenceToken = null;
    public string $gatewayId;
    public ?int $generation = null;
    public mixed $lastPromotion = null;
    public ?string $phase = null;
    public mixed $policy = null;
    public ?bool $promotionReady = null;
    public ?array $regions = null;
    public ?array $replication = null;
    public string $tenantId;
    public mixed $updatedAt = null;
}
