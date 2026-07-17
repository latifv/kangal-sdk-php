<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class DataPlaneConfigPullResponse
{
    public bool $changed;
    public ?array $changedCollections = null;
    public string $checksum;
    public ?array $collectionChecksums = null;
    public mixed $config = null;
    public mixed $delta = null;
    public string $gatewayId;
    public ?array $metadata = null;
    public string $nodeId;
    public ?array $resourceCounts = null;
    public string $tenantId;
    public string $version;
}
