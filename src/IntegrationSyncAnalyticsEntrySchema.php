<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class IntegrationSyncAnalyticsEntrySchema
{
    public mixed $durationMs = null;
    public mixed $errorCode = null;
    public mixed $id = null;
    public string $integrationId;
    public mixed $integrationName = null;
    public string $integrationSlug;
    public ?bool $manualInterventionRequired = null;
    public mixed $message = null;
    public mixed $retryAfterSeconds = null;
    public string $status;
    public mixed $syncedAt = null;
}
