<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BackgroundJobResponse
{
    public ?int $attempt = null;
    public ?bool $cancellationRequested = null;
    public string $createdAt;
    public mixed $error = null;
    public mixed $idempotencyKey = null;
    public string $jobId;
    public string $jobType;
    public int $maxAttempts;
    public int $payloadVersion;
    public mixed $replayOf = null;
    public mixed $result = null;
    public string $runAt;
    public string $status;
    public string $tenantId;
    public string $updatedAt;
}
