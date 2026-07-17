<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PromotionRequest
{
    public int $expectedGeneration;
    public string $idempotencyKey;
    public string $reason;
    public string $targetRegionId;
    public mixed $tenantId = null;
}
