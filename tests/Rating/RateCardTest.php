<?php

declare(strict_types=1);

namespace ShiftCover\Tests\Rating;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ShiftCover\Rating\RateCard;
use ShiftCover\Rating\UnratedVehicle;

final class RateCardTest extends TestCase
{
    #[Test]
    public function it_prices_a_shift_by_the_hour(): void
    {
        $rates = new RateCard(['van' => 0.62, 'car' => 0.48]);

        self::assertSame(2.48, $rates->shiftPremium('van', 4));
        self::assertSame(3.84, $rates->shiftPremium('car', 8));
    }

    #[Test]
    public function it_refuses_a_vehicle_it_has_no_rate_for(): void
    {
        $this->expectException(UnratedVehicle::class);

        (new RateCard(['van' => 0.62]))->shiftPremium('bicycle', 4);
    }
}
