<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class BackgroundWorkerHealthResponse
{
    public string $backend;
    public ?int $deadLetter = null;
    public bool $durable;
    public ?int $pending = null;
    public ?int $queued = null;
    public ?int $scheduled = null;
    public string $status;
    public ?array $workers = null;
}
