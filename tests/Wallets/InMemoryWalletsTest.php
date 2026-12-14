<?php

declare(strict_types=1);

namespace ShiftCover\Tests\Wallets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ShiftCover\Wallets\InMemoryWallets;
use ShiftCover\Wallets\UnknownDriver;
use ShiftCover\Wallets\Wallet;

final class InMemoryWalletsTest extends TestCase
{
    #[Test]
    public function it_returns_a_saved_wallet(): void
    {
        $wallets = new InMemoryWallets();
        $wallets->save(new Wallet(driverId: 'd1', balance: 15.00));

        self::assertSame(15.00, $wallets->forDriver('d1')->balance);
    }

    #[Test]
    public function changes_are_not_kept_until_the_wallet_is_saved(): void
    {
        $wallets = new InMemoryWallets();
        $wallets->save(new Wallet(driverId: 'd1', balance: 15.00));

        $wallets->forDriver('d1')->balance = 99.00;

        self::assertSame(15.00, $wallets->forDriver('d1')->balance);
    }

    #[Test]
    public function it_refuses_an_unknown_driver(): void
    {
        $this->expectException(UnknownDriver::class);

        (new InMemoryWallets())->forDriver('nobody');
    }
}
