<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

use DateTimeImmutable;

/**
 * A driver's prepaid balance, in pounds.
 */
final class Wallet
{
    public function __construct(
        public readonly string $driverId,
        public float $balance = 0.00,
        public ?DateTimeImmutable $lastChargedAt = null,
    ) {}
}
