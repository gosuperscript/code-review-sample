<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

use InvalidArgumentException;

/**
 * A driver tops up their wallet by card from the app.
 */
final class TopUpWallet
{
    public function __construct(
        private Wallets $wallets,
        private PaymentGateway $payments,
    ) {}

    public function handle(string $driverId, float $amount): void
    {
        if (! is_finite($amount) || $amount <= 0) {
            throw new InvalidArgumentException('A top-up must be a positive amount.');
        }

        $wallet = $this->wallets->forDriver($driverId);

        $this->payments->chargeCard($driverId, $amount);

        $wallet->balance += $amount;
        $this->wallets->save($wallet);
    }
}
