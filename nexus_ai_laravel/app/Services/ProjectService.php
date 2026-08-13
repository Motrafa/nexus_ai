<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function getAllProjects(): Collection
    {
        return Project::all();
    }

    public function getProjectById(int $id): Project
    {
        return Project::findOrFail($id);
    }

    public function createProject(array $data): Project
    {
        return Project::create($data);
    }

    public function updateProject(Project $project, array $data): Project
    {
        $project->update($data);
        return $project;
    }

    public function deleteProject(Project $project): bool
    {
        return $project->delete();
    }

    public function getProjectsByUser(int $userId): Collection
    {
        return Project::where('user_id', $userId)->get();
    }
}