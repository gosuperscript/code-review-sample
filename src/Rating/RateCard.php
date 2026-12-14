<?php

declare(strict_types=1);

namespace ShiftCover\Rating;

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
        if (! isset($this->hourlyRates[$vehicle])) {
            throw UnratedVehicle::named($vehicle);
        }

        return round($this->hourlyRates[$vehicle] * $hours, 2);
    }
}
