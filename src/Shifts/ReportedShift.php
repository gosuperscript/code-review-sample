<?php

declare(strict_types=1);

namespace ShiftCover\Shifts;

use DateTimeImmutable;

/**
 * One row of the delivery platform's daily shift file.
 */
final readonly class ReportedShift
{
    public function __construct(
        public string $shiftId,
        public string $driverId,
        public string $vehicle,
        public int $hours,
        public DateTimeImmutable $workedOn,
    ) {}
}
