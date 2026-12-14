<?php

declare(strict_types=1);

namespace ShiftCover\Insurer;

final class InMemoryInsurerStatement implements InsurerStatement
{
    /** @var list<array{driverId: string, premium: float, tax: float}> */
    private array $lines = [];

    public function add(string $driverId, float $premium, float $tax): void
    {
        $this->lines[] = ['driverId' => $driverId, 'premium' => $premium, 'tax' => $tax];
    }

    /**
     * @return list<array{driverId: string, premium: float, tax: float}>
     */
    public function lines(): array
    {
        return $this->lines;
    }
}
