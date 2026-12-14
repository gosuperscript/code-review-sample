<?php

declare(strict_types=1);

namespace ShiftCover\Tests\Wallets;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use ShiftCover\Wallets\InMemoryWallets;
use ShiftCover\Wallets\PaymentDeclined;
use ShiftCover\Wallets\PaymentGateway;
use ShiftCover\Wallets\TopUpWallet;
use ShiftCover\Wallets\Wallet;

final class TopUpWalletTest extends TestCase
{
    private InMemoryWallets $wallets;

    protected function setUp(): void
    {
        $this->wallets = new InMemoryWallets();
        $this->wallets->save(new Wallet(driverId: 'd1', balance: 5.00));
    }

    #[Test]
    public function it_charges_the_card_and_credits_the_wallet(): void
    {
        $payments = $this->createMock(PaymentGateway::class);
        $payments->expects(self::once())->method('chargeCard')->with('d1', 20.00);

        (new TopUpWallet($this->wallets, $payments))->handle('d1', 20.00);

        self::assertSame(25.00, $this->wallets->forDriver('d1')->balance);
    }

    #[Test]
    public function a_declined_card_leaves_the_balance_alone(): void
    {
        $payments = $this->createStub(PaymentGateway::class);
        $payments->method('chargeCard')->willThrowException(new PaymentDeclined());

        try {
            (new TopUpWallet($this->wallets, $payments))->handle('d1', 20.00);
            self::fail('Expected the payment to be declined.');
        } catch (PaymentDeclined) {
        }

        self::assertSame(5.00, $this->wallets->forDriver('d1')->balance);
    }

    #[Test]
    #[TestWith([0.00])]
    #[TestWith([-5.00])]
    #[TestWith([NAN])]
    #[TestWith([INF])]
    public function it_refuses_a_top_up_that_is_not_a_positive_amount(float $amount): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TopUpWallet($this->wallets, $this->createStub(PaymentGateway::class)))->handle('d1', $amount);
    }
}
