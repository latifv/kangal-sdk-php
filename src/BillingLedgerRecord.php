<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingLedgerRecord
{
    public bool $billingEligible;
    public string $createdAt;
    public mixed $createdBy = null;
    public string $dataQuality;
    public mixed $finalizedAt = null;
    public mixed $finalizedBy = null;
    public mixed $gatewayId = null;
    public string $idempotencyKey;
    public bool $isEstimated;
    public string $ledgerId;
    public string $periodEnd;
    public string $periodStart;
    public string $snapshotDigest;
    public string $sourceWatermark;
    public ?string $status = null;
    public MeteringBillingSummary $summary;
    public string $tenantId;
}
