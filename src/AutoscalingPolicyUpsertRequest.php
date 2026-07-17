<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class AutoscalingPolicyUpsertRequest
{
    public ?bool $enabled = null;
    public string $gatewayId;
    public ?array $labels = null;
    public ?int $maxReplicas = null;
    public ?array $metadata = null;
    public ?int $minReplicas = null;
    public mixed $name = null;
    public mixed $policyId = null;
    public ?int $scaleDownCooldownSeconds = null;
    public ?int $scaleUpCooldownSeconds = null;
    public ?string $targetComponentType = null;
    public mixed $targetCpuUtilization = null;
    public mixed $targetMemoryUtilization = null;
    public mixed $targetRequestsPerSecond = null;
    public mixed $tenantId = null;
}
