<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BillingPlan
{
    public ?float $aiMarkupPercent = null;
    public ?float $baseMonthlyUsd = null;
    public string $code;
    public ?int $includedRequests = null;
    public string $name;
    public ?float $requestOveragePer1kUsd = null;
    public ?string $requestPolicy = null;
}
