<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ReplicationEvidenceReport
{
    public mixed $checkpoint = null;
    public ExternalEvidence $evidence;
    public mixed $lagSeconds = null;
    public string $sourceRegionId;
    public string $status;
    public string $targetRegionId;
    public mixed $tenantId = null;
}
