<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use App\Traits\ApiResponseTrait;

use Illuminate\Http\JsonResponse;

class ProjectController extends Controller

{
    use ApiResponseTrait;
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(): JsonResponse
    {
        $projects = $this->projectService->getAllProjects();
        return $this->successResponse(ProjectResource::collection($projects));
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $project = $this->projectService->createProject($data);
        return $this->successResponse(new ProjectResource($project), 'Project created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $project = $this->projectService->getProjectById($id);
        return $this->successResponse(new ProjectResource($project));
    }

    public function update(ProjectRequest $request, int $id): JsonResponse
    {
        $project = $this->projectService->getProjectById($id);
        $this->authorize('update', $project);

        $updated = $this->projectService->updateProject($project, $request->validated());
        return $this->successResponse(new ProjectResource($updated), 'Project updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $project = $this->projectService->getProjectById($id);
        $this->authorize('delete', $project);

        $this->projectService->deleteProject($project);
        return $this->successResponse(null, 'Project deleted successfully');
    }
}