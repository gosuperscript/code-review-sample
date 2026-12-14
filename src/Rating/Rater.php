<?php

declare(strict_types=1);

namespace ShiftCover\Rating;

interface Rater
{
    /**
     * The premium for a shift, in pounds, before tax.
     *
     * @throws UnratedVehicle
     */
    public function shiftPremium(string $vehicle, int $hours): float;
}
