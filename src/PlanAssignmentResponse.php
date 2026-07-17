<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PlanAssignmentResponse
{
    public string $assignedAt;
    public string $assignedBy;
    public string $catalogVersion;
    public mixed $expiresAt = null;
    public string $planCode;
    public mixed $reason = null;
    public ?string $source = null;
    public string $startsAt;
    public string $tenantId;
}
