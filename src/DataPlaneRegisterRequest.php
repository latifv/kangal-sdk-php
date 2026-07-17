<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneRegisterRequest
{
    public ?array $capabilities = null;
    public mixed $clientCertSha256 = null;
    public mixed $clientCertSubject = null;
    public mixed $currentConfigVersion = null;
    public mixed $hostname = null;
    public ?bool $issueToken = null;
    public ?array $labels = null;
    public mixed $name = null;
    public mixed $nodeId = null;
    public string $tenantId;
    public mixed $version = null;
}
