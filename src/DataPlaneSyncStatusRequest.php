<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneSyncStatusRequest
{
    public mixed $currentConfigVersion = null;
    public mixed $desiredConfigVersion = null;
    public ?array $errors = null;
    public mixed $message = null;
    public ?array $metadata = null;
    public string $status;
    public string $tenantId;
}
