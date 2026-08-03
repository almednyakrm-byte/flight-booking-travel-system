<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Auth;

class TestAuth extends TestCase
{
    private $auth;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = ? AND password = ?')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->with()
            ->willReturn([
                'email' => 'test@example.com',
                'password' => 'password123',
            ]);

        // Assert login success
        $result = $this->auth->login($this->request, $this->response);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = ? AND password = ?')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->with()
            ->willReturn([
                'email' => 'test@example.com',
                'password' => 'wrongpassword',
            ]);

        // Assert login failure
        $result = $this->auth->login($this->request, $this->response);
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (?, ?)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->with()
            ->willReturn([
                'email' => 'test@example.com',
                'password' => 'password123',
            ]);

        // Assert register success
        $result = $this->auth->register($this->request, $this->response);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (?, ?)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->auth->setDatabase($dbMock);

        // Mock request data
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->with()
            ->willReturn([
                'email' => '',
                'password' => '',
            ]);

        // Assert register failure
        $result = $this->auth->register($this->request, $this->response);
        $this->assertFalse($result);
    }
}