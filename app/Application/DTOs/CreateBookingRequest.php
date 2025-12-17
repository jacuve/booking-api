<?php

namespace App\Application\DTOs;

class CreateBookingRequest
{
    public function __construct(
        public int $userId,
        public string $startDate,
        public string $endDate
    ) {}
}
