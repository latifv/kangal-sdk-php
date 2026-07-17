<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingPeriodCloseRequest
{
    public mixed $gatewayId = null;
    public string $periodEnd;
    public string $periodStart;
    public mixed $sourceWatermark = null;
    public mixed $tenantId = null;
}
