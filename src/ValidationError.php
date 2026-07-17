<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class ValidationError
{
    public ?array $ctx = null;
    public mixed $input = null;
    public array $loc;
    public string $msg;
    public string $type;
}
