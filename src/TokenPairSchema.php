<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class TokenPairSchema
{
    public string $accessToken;
    public int $expiresIn;
    public string $refreshToken;
    public ?string $tokenType = null;
}
