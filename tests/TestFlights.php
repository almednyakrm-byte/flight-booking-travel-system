<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestFlights extends TestCase
{
    private $pdo;
    private $flightController;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->flightController = new FlightController($this->pdo);
    }

    public function testGetFlights()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'flight_number' => 'AA123'],
                ['id' => 2, 'flight_number' => 'AA456'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM flights')
            ->willReturn($stmt);

        $response = $this->flightController->getFlights();
        $this->assertIsArray($response);
        $this->assertCount(2, $response);
    }

    public function testGetFlightById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'flight_number' => 'AA123']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM flights WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->flightController->getFlightById(1);
        $this->assertIsArray($response);
        $this->assertEquals(1, $response['id']);
    }

    public function testCreateFlight()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['AA789']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO flights (flight_number) VALUES (?)')
            ->willReturn($stmt);

        $response = $this->flightController->createFlight(['flight_number' => 'AA789']);
        $this->assertTrue($response);
    }

    public function testUpdateFlight()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['AA456', 1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE flights SET flight_number = ? WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->flightController->updateFlight(1, ['flight_number' => 'AA456']);
        $this->assertTrue($response);
    }

    public function testDeleteFlight()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM flights WHERE id = ?')
            ->willReturn($stmt);

        $response = $this->flightController->deleteFlight(1);
        $this->assertTrue($response);
    }
}

class FlightController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getFlights()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM flights');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFlightById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM flights WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createFlight($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO flights (flight_number) VALUES (?)');
        return $stmt->execute([$data['flight_number']]);
    }

    public function updateFlight($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE flights SET flight_number = ? WHERE id = ?');
        return $stmt->execute([$data['flight_number'], $id]);
    }

    public function deleteFlight($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM flights WHERE id = ?');
        return $stmt->execute([$id]);
    }
}