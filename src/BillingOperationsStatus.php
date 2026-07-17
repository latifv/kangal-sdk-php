<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingOperationsStatus
{
    public BillingEntitlementStatus $entitlement;
    public string $generatedAt;
    public ?array $periods = null;
    public string $tenantId;
    public ?array $totals = null;
}
