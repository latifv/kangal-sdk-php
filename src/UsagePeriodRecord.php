<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class UsagePeriodRecord
{
    public string $closedAt;
    public mixed $closedBy = null;
    public mixed $gatewayId = null;
    public string $periodEnd;
    public string $periodId;
    public string $periodKey;
    public string $periodStart;
    public string $sourceWatermark;
    public ?string $status = null;
    public MeteringBillingSummary $summary;
    public string $tenantId;
    public string $usageDigest;
}
