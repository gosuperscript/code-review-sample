<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

use RuntimeException;

final class UnknownDriver extends RuntimeException
{
    public static function withId(string $driverId): self
    {
        return new self(sprintf('No wallet exists for driver "%s".', $driverId));
    }
}
