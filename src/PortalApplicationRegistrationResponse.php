<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PortalApplicationRegistrationResponse
{
    public mixed $apiVersion = null;
    public mixed $apiVersionId = null;
    public string $appName;
    public ?bool $approvalRequired = null;
    public PortalConsumerSummary $consumer;
    public mixed $createdAt = null;
    public mixed $credential = null;
    public string $developerEmail;
    public mixed $developerName = null;
    public mixed $gatewayId = null;
    public string $id;
    public mixed $rejectionReason = null;
    public ?array $requestedScopes = null;
    public mixed $reviewedAt = null;
    public mixed $reviewedBy = null;
    public string $serviceId;
    public mixed $serviceName = null;
    public ?string $status = null;
    public string $tenantId;
}
