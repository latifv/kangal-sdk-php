<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingInvoicePreview
{
    public ?bool $billingEligible = null;
    public ?string $currency = null;
    public string $invoiceId;
    public ?bool $isEstimated = null;
    public ?array $lineItems = null;
    public string $periodEnd;
    public string $periodStart;
    public ?string $status = null;
    public ?float $subtotalUsd = null;
    public ?float $taxUsd = null;
    public ?float $totalUsd = null;
    public ?array $usageSources = null;
}
