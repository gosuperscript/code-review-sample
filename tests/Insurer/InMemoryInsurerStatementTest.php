<?php

declare(strict_types=1);

namespace ShiftCover\Tests\Insurer;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ShiftCover\Insurer\InMemoryInsurerStatement;

final class InMemoryInsurerStatementTest extends TestCase
{
    #[Test]
    public function it_records_each_line_in_order(): void
    {
        $statement = new InMemoryInsurerStatement();

        $statement->add('d1', 2.50, 0.30);
        $statement->add('d2', 3.00, 0.36);

        self::assertSame([
            ['driverId' => 'd1', 'premium' => 2.50, 'tax' => 0.30],
            ['driverId' => 'd2', 'premium' => 3.00, 'tax' => 0.36],
        ], $statement->lines());
    }
}
