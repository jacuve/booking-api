<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Booking;

interface BookingRepository
{
    public function save(Booking $booking): Booking;
    public function hasOverlap(
        int $userId,
        Booking $booking
    ): bool;
}
