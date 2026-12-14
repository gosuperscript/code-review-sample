<?php

declare(strict_types=1);

namespace ShiftCover\Wallets;

interface PaymentGateway
{
    /**
     * Charge the driver's saved card.
     *
     * @throws PaymentDeclined
     */
    public function chargeCard(string $driverId, float $amount): void;
}
