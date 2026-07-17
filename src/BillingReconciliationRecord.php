<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingReconciliationRecord
{
    public BillingReconciliationEvidence $evidence;
    public string $invoiceRecordId;
    public string $periodId;
    public string $reconciledAt;
    public mixed $reconciledBy = null;
    public string $reconciliationId;
    public string $recordDigest;
    public string $status;
    public string $tenantId;
}
