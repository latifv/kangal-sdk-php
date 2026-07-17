<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class PortalSdkArtifactResponse
{
    public string $content;
    public string $contractSha256;
    public ?string $encoding = null;
    public string $filename;
    public ?array $files = null;
    public PortalSdkGenerator $generator;
    public ?string $mediaType = null;
    public ?int $schemaVersion = null;
    public string $sha256;
    public int $sizeBytes;
}
