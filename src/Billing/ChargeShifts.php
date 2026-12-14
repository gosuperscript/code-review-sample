<?php

declare(strict_types=1);

namespace ShiftCover\Billing;

use ShiftCover\Clock\Clock;
use ShiftCover\Insurer\InsurerStatement;
use ShiftCover\Rating\Rater;
use ShiftCover\Shifts\ReportedShift;
use ShiftCover\Wallets\Wallets;

final class ChargeShifts
{
    public function __construct(
        private Wallets $wallets,
        private Rater $rater,
        private InsurerStatement $statement,
        private Clock $clock,
    ) {}

    /** @param list<ReportedShift> $shifts */
    public function handle(array $shifts, bool $autoTopUp = false): void
    {
        foreach ($shifts as $shift) {
            $wallet = $this->wallets->forDriver($shift->driverId);

            // Price the shift at the current rate.
            $premium = $this->rater->shiftPremium($shift->vehicle, $shift->hours);
            $tax = round($premium * 0.12, 2);
            $total = $premium + $tax;

            if ($wallet->balance < $total) {
                if (! $autoTopUp) {
                    continue;
                }

                // Top the wallet up so the shift can be charged.
                $wallet->balance += 10.00;
            }

            $wallet->balance -= $total;
            $wallet->lastChargedAt = $this->clock->now();
            $this->wallets->save($wallet);

            $this->statement->add($shift->driverId, $premium, $tax);
        }
    }
}
