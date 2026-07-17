<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PersistedInvoiceRecord
{
    public string $finalizedAt;
    public mixed $finalizedBy = null;
    public mixed $gatewayId = null;
    public BillingInvoicePreview $invoice;
    public string $invoiceDigest;
    public string $invoiceId;
    public string $invoiceRecordId;
    public string $periodId;
    public ?string $status = null;
    public string $tenantId;
}
