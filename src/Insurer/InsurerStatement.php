<?php

declare(strict_types=1);

namespace ShiftCover\Insurer;

/**
 * What we owe the insurer. Settled monthly.
 */
interface InsurerStatement
{
    public function add(string $driverId, float $premium, float $tax): void;
}
