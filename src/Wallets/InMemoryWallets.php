<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

/**
 * Behaves like a database-backed repository: every read returns a fresh copy,
 * and changes are only kept once saved.
 */
final class InMemoryWallets implements Wallets
{
    /** @var array<string, Wallet> */
    private array $wallets = [];

    public function forDriver(string $driverId): Wallet
    {
        if (! isset($this->wallets[$driverId])) {
            throw UnknownDriver::withId($driverId);
        }

        return clone $this->wallets[$driverId];
    }

    public function save(Wallet $wallet): void
    {
        $this->wallets[$wallet->driverId] = clone $wallet;
    }
}
