<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

interface Wallets
{
    /**
     * @throws UnknownDriver
     */
    public function forDriver(string $driverId): Wallet;

    public function save(Wallet $wallet): void;
}
