<?php

declare(strict_types=1);

namespace ShiftCover\Rating;

use InvalidArgumentException;

/**
 * The insurer's published hourly rates, by vehicle type.
 */
final readonly class RateCard implements Rater
{
    /**
     * @param array<string, float> $hourlyRates
     */
    public function __construct(
        private array $hourlyRates,
    ) {}

    public function shiftPremium(string $vehicle, int $hours): float
    {
        if ($hours <= 0 || $hours > 24) {
            throw new InvalidArgumentException('A shift must last between 1 and 24 hours.');
        }

        if (! isset($this->hourlyRates[$vehicle])) {
            throw UnratedVehicle::named($vehicle);
        }

        return round($this->hourlyRates[$vehicle] * $hours, 2);
    }
}
