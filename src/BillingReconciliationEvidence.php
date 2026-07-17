<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingReconciliationEvidence
{
    public ?int $aiTokens = null;
    public ?float $differenceUsd = null;
    public ?int $gatewayCount = null;
    public string $invoiceDigest;
    public ?float $invoiceTotalUsd = null;
    public ?int $lineItemCount = null;
    public ?string $method = null;
    public ?int $requestCount = null;
    public string $sourceWatermark;
    public string $usageDigest;
    public ?float $usageTotalUsd = null;
}
