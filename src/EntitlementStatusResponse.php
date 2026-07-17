<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class EntitlementStatusResponse
{
    public PlanAssignmentResponse $assignment;
    public string $catalogVersion;
    public array $features;
    public string $tenantId;
}
