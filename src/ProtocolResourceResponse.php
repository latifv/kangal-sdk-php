<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ProtocolResourceResponse
{
    public ?string $agentVersion = null;
    public ?array $allowedOrigins = null;
    public mixed $createdAt = null;
    public ?string $description = null;
    public mixed $discoveryHost = null;
    public ?bool $enabled = null;
    public string $gatewayId;
    public string $id;
    public string $kind;
    public ?array $labels = null;
    public ?int $maxConcurrency = null;
    public ?int $maxRequestBytes = null;
    public ?int $maxResponseBytes = null;
    public string $name;
    public ?array $promptAllowlist = null;
    public ?int $quotaRequestsPerMinute = null;
    public ?array $requiredScopes = null;
    public ?array $resourceAllowlist = null;
    public ?array $skills = null;
    public string $tenantId;
    public ?float $timeoutSeconds = null;
    public ?array $toolAllowlist = null;
    public mixed $updatedAt = null;
    public mixed $upstreamBearerToken = null;
    public string $upstreamUrl;
}
