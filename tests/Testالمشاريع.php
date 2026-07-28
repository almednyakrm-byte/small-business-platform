<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use App\Repository\ProjectsRepository;
use App\Service\ProjectsService;

class Testالمشاريع extends TestCase
{
    private $projectsRepository;
    private $projectsService;

    protected function setUp(): void
    {
        $this->projectsRepository = $this->createMock(ProjectsRepository::class);
        $this->projectsService = new ProjectsService($this->projectsRepository);
    }

    public function testGetProjects()
    {
        $expectedResponse = [
            'projects' => [
                ['id' => 1, 'name' => 'Project 1'],
                ['id' => 2, 'name' => 'Project 2'],
            ],
        ];

        $this->projectsRepository->expects($this->once())
            ->method('getAllProjects')
            ->willReturn($expectedResponse['projects']);

        $response = $this->projectsService->getProjects();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateProject()
    {
        $projectData = ['name' => 'New Project'];
        $expectedResponse = ['id' => 3, 'name' => 'New Project'];

        $this->projectsRepository->expects($this->once())
            ->method('createProject')
            ->with($projectData)
            ->willReturn($expectedResponse);

        $response = $this->projectsService->createProject($projectData);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateProject()
    {
        $projectId = 1;
        $projectData = ['name' => 'Updated Project'];
        $expectedResponse = ['id' => 1, 'name' => 'Updated Project'];

        $this->projectsRepository->expects($this->once())
            ->method('updateProject')
            ->with($projectId, $projectData)
            ->willReturn($expectedResponse);

        $response = $this->projectsService->updateProject($projectId, $projectData);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteProject()
    {
        $projectId = 1;

        $this->projectsRepository->expects($this->once())
            ->method('deleteProject')
            ->with($projectId);

        $response = $this->projectsService->deleteProject($projectId);

        $this->assertEquals(true, $response);
    }
}



// ProjectsRepository.php

namespace App\Repository;

class ProjectsRepository
{
    public function getAllProjects()
    {
        // Mocked method to return all projects
        return [
            ['id' => 1, 'name' => 'Project 1'],
            ['id' => 2, 'name' => 'Project 2'],
        ];
    }

    public function createProject(array $projectData)
    {
        // Mocked method to create a new project
        return ['id' => 3, 'name' => $projectData['name']];
    }

    public function updateProject(int $projectId, array $projectData)
    {
        // Mocked method to update an existing project
        return ['id' => $projectId, 'name' => $projectData['name']];
    }

    public function deleteProject(int $projectId)
    {
        // Mocked method to delete a project
        return true;
    }
}



// ProjectsService.php

namespace App\Service;

class ProjectsService
{
    private $projectsRepository;

    public function __construct(ProjectsRepository $projectsRepository)
    {
        $this->projectsRepository = $projectsRepository;
    }

    public function getProjects()
    {
        return $this->projectsRepository->getAllProjects();
    }

    public function createProject(array $projectData)
    {
        return $this->projectsRepository->createProject($projectData);
    }

    public function updateProject(int $projectId, array $projectData)
    {
        return $this->projectsRepository->updateProject($projectId, $projectData);
    }

    public function deleteProject(int $projectId)
    {
        return $this->projectsRepository->deleteProject($projectId);
    }
}