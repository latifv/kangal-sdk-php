<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class FeatureEntitlementStatus
{
    public bool $enabled;
    public ?bool $exceeded = null;
    public string $featureKey;
    public mixed $limit = null;
    public string $mode;
    public string $name;
    public ?bool $overridden = null;
    public mixed $periodEndsAt = null;
    public string $periodKey;
    public string $quotaPeriod;
    public mixed $remaining = null;
    public ?int $reserved = null;
    public ?int $used = null;
    public ?bool $warning = null;
}
