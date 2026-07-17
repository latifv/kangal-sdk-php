<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PluginLatencySummary
{
    public mixed $avgLatencyMs = null;
    public mixed $p95LatencyMs = null;
    public string $plugin;
    public ?int $sampleCount = null;
    public string $stage;
}
