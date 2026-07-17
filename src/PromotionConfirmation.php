<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PromotionConfirmation
{
    public array $attestations;
    public ExternalEvidence $evidence;
    public string $fenceToken;
    public int $generation;
    public bool $previousPrimaryFenced;
    public string $targetRegionId;
    public mixed $tenantId = null;
}
