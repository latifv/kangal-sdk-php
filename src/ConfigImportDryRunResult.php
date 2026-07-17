<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ConfigImportDryRunResult
{
    public ?array $counts = null;
    public mixed $diff = null;
    public ?bool $dryRun = null;
    public string $fingerprint;
    public ConfigValidationResult $validation;
    public ?array $wouldInsert = null;
    public ?array $wouldSkip = null;
    public ?array $wouldUpdate = null;
}
