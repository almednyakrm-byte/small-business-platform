<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المبيعاتController;
use App\Repository\المبيعاتRepository;
use App\Entity\المبيعات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالمبيعات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(المبيعاتRepository::class);
        $this->controller = new المبيعاتController($this->repository);

        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->repository->method('getPDO')->willReturn($this->pdo);
    }

    public function testGetAll()
    {
        $this->repository->method('findAll')->willReturn([
            new المبيعات(),
            new المبيعات(),
        ]);

        $response = $this->controller->getAll();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetOne()
    {
        $id = 1;
        $this->repository->method('find')->with($id)->willReturn(new المبيعات());

        $response = $this->controller->getOne($id);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPost()
    {
        $data = [
            'field1' => 'value1',
            'field2' => 'value2',
        ];

        $this->pdo->expects($this->once())->method('prepare')->with('INSERT INTO المبيعات (field1, field2) VALUES (:field1, :field2)');
        $this->pdo->expects($this->once())->method('execute')->with($data);

        $response = $this->controller->post($data);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPut()
    {
        $id = 1;
        $data = [
            'field1' => 'value1',
            'field2' => 'value2',
        ];

        $this->pdo->expects($this->once())->method('prepare')->with('UPDATE المبيعات SET field1 = :field1, field2 = :field2 WHERE id = :id');
        $this->pdo->expects($this->once())->method('execute')->with($data + ['id' => $id]);

        $response = $this->controller->put($id, $data);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDelete()
    {
        $id = 1;

        $this->pdo->expects($this->once())->method('prepare')->with('DELETE FROM المبيعات WHERE id = :id');
        $this->pdo->expects($this->once())->method('execute')->with(['id' => $id]);

        $response = $this->controller->delete($id);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This code assumes that the `المبيعاتController` class and the `المبيعاتRepository` class are already defined, and that the `المبيعات` entity is also defined. The `PDO` class is also assumed to be available. The `createMock` method is used to create mock objects for the `PDO` and `المبيعاتRepository` classes. The `expects` method is used to specify the expected behavior of the mock objects. The `method` method is used to specify the method that should be called on the mock object. The `willReturn` method is used to specify the return value of the method. The `with` method is used to specify the arguments that should be passed to the method.