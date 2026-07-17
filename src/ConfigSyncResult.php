<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ConfigSyncResult
{
    public ConfigDiffResult $diff;
    public bool $dryRun;
    public mixed $preview = null;
    public mixed $result = null;
    public mixed $snapshot = null;
    public ConfigValidationResult $validation;
}
