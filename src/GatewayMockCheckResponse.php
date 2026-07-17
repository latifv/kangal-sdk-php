<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayMockCheckResponse
{
    public ?int $checked = null;
    public ?int $failed = null;
    public string $gatewayId;
    public ?int $passed = null;
    public ?array $results = null;
    public ?int $skipped = null;
    public string $tenantId;
}
