<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkillRequest;
use App\Http\Resources\SkillResource;
use App\Services\SkillService;
use App\Traits\ApiResponseTrait; 
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
     use ApiResponseTrait; 
    protected SkillService $skillService;

    public function __construct(SkillService $skillService)
    {
        $this->skillService = $skillService;
    }

    /**
     * جلب جميع المهارات
     */
    public function index(): JsonResponse
    {
        $skills = $this->skillService->getAllSkills();
        return $this->successResponse(SkillResource::collection($skills));
    }

    /**
     * إنشاء مهارة جديدة
     */
    public function store(SkillRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id(); // ربط المهارة بالمستخدم الحالي

        $skill = $this->skillService->createSkill($data);
        return $this->successResponse(new SkillResource($skill), 'Skill created successfully', 201);
    }

    /**
     * جلب مهارة محددة
     */
    public function show(int $id): JsonResponse
    {
        $skill = $this->skillService->getSkillById($id);
        return $this->successResponse(new SkillResource($skill));
    }

    /**
     * تحديث مهارة
     */
    public function update(SkillRequest $request, int $id): JsonResponse
    {
        $skill = $this->skillService->getSkillById($id);
        $this->authorize('update', $skill);

        $updated = $this->skillService->updateSkill($skill, $request->validated());
        return $this->successResponse(new SkillResource($updated), 'Skill updated successfully');
    }

    /**
     * حذف مهارة
     */
    public function destroy(int $id): JsonResponse
    {
        $skill = $this->skillService->getSkillById($id);
        $this->authorize('delete', $skill);

        $this->skillService->deleteSkill($skill);
        return $this->successResponse(null, 'Skill deleted successfully');
    }
}