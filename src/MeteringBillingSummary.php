<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class MeteringBillingSummary
{
    public int $days;
    public mixed $gatewayId = null;
    public ?array $gateways = null;
    public string $generatedAt;
    public BillingInvoicePreview $invoice;
    public ?array $plans = null;
    public string $tenantId;
    public ?array $totals = null;
}
