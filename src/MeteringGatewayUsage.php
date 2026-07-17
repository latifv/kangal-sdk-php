<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class MeteringGatewayUsage
{
    public ?int $activeApplications = null;
    public ?float $aiCostUsd = null;
    public ?int $aiTokens = null;
    public ?bool $billingEligible = null;
    public string $gatewayId;
    public string $gatewayName;
    public ?int $includedRequests = null;
    public ?bool $isEstimated = null;
    public ?int $overageRequests = null;
    public ?int $pendingApplications = null;
    public string $planCode;
    public string $planName;
    public BillingQuotaStatus $quota;
    public ?int $requestCount = null;
    public ?float $requestOverageUsd = null;
    public ?float $totalEstimatedUsd = null;
    public ?string $usageSource = null;
    public mixed $usageWindowDays = null;
}
