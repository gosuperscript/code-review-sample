<?php

declare(strict_types=1);

namespace ShiftCover\Rating;

use RuntimeException;

final class UnratedVehicle extends RuntimeException
{
    public static function named(string $vehicle): self
    {
        return new self(sprintf('There is no rate for vehicle type "%s".', $vehicle));
    }
}
