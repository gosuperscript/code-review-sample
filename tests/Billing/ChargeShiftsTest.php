<?php

declare(strict_types=1);

namespace ShiftCover\Tests\Billing;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use ShiftCover\Billing\ChargeShifts;
use ShiftCover\Clock\FixedClock;
use ShiftCover\Insurer\InMemoryInsurerStatement;
use ShiftCover\Rating\Rater;
use ShiftCover\Shifts\ReportedShift;
use ShiftCover\Wallets\InMemoryWallets;
use ShiftCover\Wallets\Wallet;

final class ChargeShiftsTest extends TestCase
{
    private InMemoryWallets $wallets;

    private InMemoryInsurerStatement $statement;

    protected function setUp(): void
    {
        $this->wallets = new InMemoryWallets();
        $this->statement = new InMemoryInsurerStatement();
    }

    public function test_it_charges_a_shift_to_the_wallet(): void
    {
        $rater = $this->createStub(Rater::class);
        $rater->method('shiftPremium')->willReturn(2.50);

        $this->walletWithBalance(driverId: 'd1', balance: 20.00);
        $shift = $this->shift(driverId: 'd1', vehicle: 'van', hours: 4);

        $this->handler($rater)->handle([$shift]);

        $expected = 20.00 - (2.50 + round(2.50 * 0.12, 2));

        self::assertSame($expected, $this->wallets->forDriver('d1')->balance);
    }

    private function walletWithBalance(string $driverId, float $balance): void
    {
        $this->wallets->save(new Wallet(driverId: $driverId, balance: $balance));
    }

    private function shift(string $driverId, string $vehicle, int $hours): ReportedShift
    {
        return new ReportedShift(
            shiftId: uniqid('shift_'),
            driverId: $driverId,
            vehicle: $vehicle,
            hours: $hours,
            workedOn: new DateTimeImmutable('2026-12-13'),
        );
    }

    private function handler(Rater $rater): ChargeShifts
    {
        return new ChargeShifts(
            $this->wallets,
            $rater,
            $this->statement,
            new FixedClock(new DateTimeImmutable('2026-12-14 06:00:00')),
        );
    }
}
