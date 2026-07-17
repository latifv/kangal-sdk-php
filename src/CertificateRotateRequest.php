<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class CertificateRotateRequest
{
    public string $certPem;
    public string $keyPem;
    public mixed $name = null;
    public mixed $rotatedBy = null;
}
