<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ObservabilityRetentionPolicy
{
    public string $id;
    public ?int $maximumHours = null;
    public ?int $minimumHours = null;
    public int $retentionHours;
    public string $tenantId;
    public mixed $updatedAt = null;
    public mixed $updatedBy = null;
}
