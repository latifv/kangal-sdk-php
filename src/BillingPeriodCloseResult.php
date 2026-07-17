<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingPeriodCloseResult
{
    public PersistedInvoiceRecord $invoice;
    public UsagePeriodRecord $period;
    public BillingReconciliationRecord $reconciliation;
}
