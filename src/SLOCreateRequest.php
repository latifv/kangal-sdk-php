<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class SLOCreateRequest
{
    public ?SLOAlertPolicy $alertPolicy = null;
    public mixed $description = null;
    public ?bool $enabled = null;
    public ?int $evaluationWindowMinutes = null;
    public mixed $gatewayId = null;
    public string $name;
    public SLOObjective $objective;
    public mixed $tenantId = null;
}
