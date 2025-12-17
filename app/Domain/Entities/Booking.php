<?php

namespace App\Domain\Entities;

use DateTimeImmutable;

class Booking
{
    public function __construct(
        public readonly int $userId,
        public readonly DateTimeImmutable $startDate,
        public readonly DateTimeImmutable $endDate
    ) {
        if ($startDate >= $endDate) {
            throw new \InvalidArgumentException('Invalid booking dates');
        }
    }
}
