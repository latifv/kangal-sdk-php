<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class CustomDomainJobResponse
{
    public ?int $attempts = null;
    public string $domainId;
    public string $gatewayId;
    public int $generation;
    public string $id;
    public mixed $lastError = null;
    public string $operation;
    public mixed $runAfter = null;
    public string $status;
    public string $tenantId;
}
