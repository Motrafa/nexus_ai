<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CareerScoreRequest;
use App\Http\Resources\CareerScoreResource;
use App\Services\CareerScoreService;
use Illuminate\Http\JsonResponse;

class CareerScoreController extends Controller
{
    protected CareerScoreService $careerScoreService;

    public function __construct(CareerScoreService $careerScoreService)
    {
        $this->careerScoreService = $careerScoreService;
    }

    public function index(): JsonResponse
    {
        $scores = $this->careerScoreService->getAllCareerScores();
        return $this->successResponse(CareerScoreResource::collection($scores));
    }

    public function store(CareerScoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['calculated_at'] = now();

        $score = $this->careerScoreService->createCareerScore($data);
        return $this->successResponse(new CareerScoreResource($score), 'Career score created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $score = $this->careerScoreService->getCareerScoreById($id);
        return $this->successResponse(new CareerScoreResource($score));
    }

    public function update(CareerScoreRequest $request, int $id): JsonResponse
    {
        $score = $this->careerScoreService->getCareerScoreById($id);
        $this->authorize('update', $score);

        $updated = $this->careerScoreService->updateCareerScore($score, $request->validated());
        return $this->successResponse(new CareerScoreResource($updated), 'Career score updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $score = $this->careerScoreService->getCareerScoreById($id);
        $this->authorize('delete', $score);

        $this->careerScoreService->deleteCareerScore($score);
        return $this->successResponse(null, 'Career score deleted successfully');
    }
}