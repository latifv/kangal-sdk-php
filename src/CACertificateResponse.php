<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class CACertificateResponse
{
    public string $certDigest;
    public string $certPem;
    public string $gatewayId;
    public string $id;
    public ?array $labels = null;
    public ?array $metadata = null;
    public string $name;
    public ?array $tags = null;
    public string $tenantId;
}
