<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Application\UseCases\CreateBooking;
use App\Application\DTOs\CreateBookingRequest;
use App\Domain\Repositories\BookingRepository;
use App\Domain\Entities\Booking;

class InMemoryBookingRepository implements BookingRepository
{
    private array $bookings = [];

    public function save(Booking $booking): Booking
    {
        $this->bookings[] = $booking;
        return $booking;
    }

    public function hasOverlap(int $userId, Booking $booking): bool
    {
        foreach ($this->bookings as $existing) {
            if (
                $existing->userId === $userId &&
                $booking->startDate < $existing->endDate &&
                $booking->endDate > $existing->startDate
            ) {
                return true;
            }
        }
        return false;
    }
}

class CreateBookingTest extends TestCase
{
    public function test_create_booking_success()
    {
        $repo = new InMemoryBookingRepository();
        $useCase = new CreateBooking($repo);

        $dto = new CreateBookingRequest(
            userId: 1,
            startDate: '2025-01-01',
            endDate: '2025-01-05'
        );

        $booking = $useCase->execute($dto);

        $this->assertEquals(1, $booking->userId);
    }

    public function test_booking_overlap_throws_exception()
    {
        $this->expectException(\Exception::class);

        $repo = new InMemoryBookingRepository();
        $useCase = new CreateBooking($repo);

        $dto1 = new CreateBookingRequest(1, '2025-01-01', '2025-01-05');
        $useCase->execute($dto1);

        $dto2 = new CreateBookingRequest(1, '2025-01-03', '2025-01-06');
        $useCase->execute($dto2);
    }
}
