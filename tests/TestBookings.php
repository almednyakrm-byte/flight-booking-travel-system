<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\BookingsController;
use App\Repository\BookingsRepository;
use App\Service\BookingsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestBookings extends TestCase
{
    private $bookingsController;
    private $bookingsRepository;
    private $bookingsService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->bookingsRepository = $this->createMock(BookingsRepository::class);
        $this->bookingsService = $this->createMock(BookingsService::class);
        $this->bookingsController = new BookingsController($this->bookingsRepository, $this->bookingsService);
    }

    public function testGetBookings()
    {
        $this->bookingsRepository->expects($this->once())
            ->method('getAllBookings')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe']
            ]);

        $response = $this->bookingsController->getBookings();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe']
        ], json_decode($response->getBody()->getContents(), true));
    }

    public function testCreateBooking()
    {
        $this->bookingsService->expects($this->once())
            ->method('createBooking')
            ->with(['name' => 'John Doe', 'email' => 'john@example.com'])
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $response = $this->bookingsController->createBooking(['name' => 'John Doe', 'email' => 'john@example.com']);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe'], json_decode($response->getBody()->getContents(), true));
    }

    public function testUpdateBooking()
    {
        $this->bookingsRepository->expects($this->once())
            ->method('getBookingById')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $this->bookingsService->expects($this->once())
            ->method('updateBooking')
            ->with(1, ['name' => 'Jane Doe'])
            ->willReturn(['id' => 1, 'name' => 'Jane Doe']);

        $response = $this->bookingsController->updateBooking(1, ['name' => 'Jane Doe']);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Jane Doe'], json_decode($response->getBody()->getContents(), true));
    }

    public function testDeleteBooking()
    {
        $this->bookingsRepository->expects($this->once())
            ->method('getBookingById')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $this->bookingsService->expects($this->once())
            ->method('deleteBooking')
            ->with(1)
            ->willReturn(true);

        $response = $this->bookingsController->deleteBooking(1);
        $this->assertEquals(200, $response->getStatusCode());
    }
}



// BookingsController.php

namespace App\Controller;

use App\Repository\BookingsRepository;
use App\Service\BookingsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class BookingsController
{
    private $bookingsRepository;
    private $bookingsService;

    public function __construct(BookingsRepository $bookingsRepository, BookingsService $bookingsService)
    {
        $this->bookingsRepository = $bookingsRepository;
        $this->bookingsService = $bookingsService;
    }

    public function getBookings(): Response
    {
        $bookings = $this->bookingsRepository->getAllBookings();
        return new JsonResponse($bookings, 200);
    }

    public function createBooking(Request $request): Response
    {
        $booking = $request->request->all();
        $booking = $this->bookingsService->createBooking($booking);
        return new JsonResponse($booking, 201);
    }

    public function updateBooking(int $id, array $booking): Response
    {
        $booking = $this->bookingsRepository->getBookingById($id);
        if (!$booking) {
            return new Response('Booking not found', 404);
        }
        $booking = $this->bookingsService->updateBooking($id, $booking);
        return new JsonResponse($booking, 200);
    }

    public function deleteBooking(int $id): Response
    {
        $booking = $this->bookingsRepository->getBookingById($id);
        if (!$booking) {
            return new Response('Booking not found', 404);
        }
        $this->bookingsService->deleteBooking($id);
        return new Response('', 200);
    }
}