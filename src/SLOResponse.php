<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class SLOResponse
{
    public ?SLOAlertStatus $alert = null;
    public SLOAlertPolicy $alertPolicy;
    public string $createdAt;
    public mixed $description = null;
    public bool $enabled;
    public mixed $evaluation = null;
    public int $evaluationWindowMinutes;
    public mixed $gatewayId = null;
    public string $id;
    public string $name;
    public SLOObjective $objective;
    public string $tenantId;
    public string $updatedAt;
}
