<?php

namespace App\Services;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;

class SkillService
{
    public function getAllSkills(): Collection
    {
        return Skill::all();
    }

    public function getSkillById(int $id): Skill
    {
        return Skill::findOrFail($id);
    }

    public function createSkill(array $data): Skill
    {
        return Skill::create($data);
    }

    public function updateSkill(Skill $skill, array $data): Skill
    {
        $skill->update($data);
        return $skill;
    }

    public function deleteSkill(Skill $skill): bool
    {
        return $skill->delete();
    }

    public function getSkillsByUser(int $userId): Collection
    {
        return Skill::where('user_id', $userId)->get();
    }
}