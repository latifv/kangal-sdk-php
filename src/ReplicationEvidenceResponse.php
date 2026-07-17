<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ReplicationEvidenceResponse
{
    public mixed $checkpoint = null;
    public string $createdAt;
    public ExternalEvidence $evidence;
    public string $gatewayId;
    public string $id;
    public mixed $lagSeconds = null;
    public string $recordedBy;
    public string $sourceRegionId;
    public string $status;
    public string $targetRegionId;
    public mixed $tenantId = null;
}
