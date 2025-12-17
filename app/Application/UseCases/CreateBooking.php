<?php

namespace App\Application\UseCases;

use App\Domain\Entities\Booking;
use App\Domain\Repositories\BookingRepository;
use App\Application\DTOs\CreateBookingRequest;
use DateTimeImmutable;

class CreateBooking
{
    public function __construct(
        private BookingRepository $bookingRepository
    ) {}

    public function execute(CreateBookingRequest $dto): Booking
    {
        $booking = new Booking(
            userId: $dto->userId,
            startDate: new DateTimeImmutable($dto->startDate),
            endDate: new DateTimeImmutable($dto->endDate),
        );

        if ($this->bookingRepository->hasOverlap($dto->userId, $booking)) {
            throw new \Exception('Booking overlaps');
        }

        return $this->bookingRepository->save($booking);
    }
}
