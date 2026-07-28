<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\المحركاتController;
use App\Repository\المحركاتRepository;
use App\Entity\المحركات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;

class Testالمحركات extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(المحركاتRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new المحركاتController($this->repository, $this->router);
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetOne(): void
    {
        $expectedResponse = ['data' => []];

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $response = $this->controller->getOne($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetOneNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $this->controller->getOne($this->request);
    }

    public function testCreate(): void
    {
        $expectedResponse = ['data' => []];

        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(المحركات::class))
            ->willReturn($expectedResponse['data']);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test']);

        $response = $this->controller->create($this->request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdate(): void
    {
        $expectedResponse = ['data' => []];

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(المحركات::class))
            ->willReturn($expectedResponse['data']);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test']);

        $response = $this->controller->update($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdateNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Test']);

        $this->controller->update($this->request);
    }

    public function testDelete(): void
    {
        $expectedResponse = ['data' => []];

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(المحركات::class));

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $response = $this->controller->delete($this->request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => 1]);

        $this->controller->delete($this->request);
    }
}