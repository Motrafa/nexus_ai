<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InterviewAnswerRequest;
use App\Http\Resources\InterviewAnswerResource;
use App\Services\InterviewAnswerService;
use Illuminate\Http\JsonResponse;

class InterviewAnswerController extends Controller
{
    protected InterviewAnswerService $answerService;

    public function __construct(InterviewAnswerService $answerService)
    {
        $this->answerService = $answerService;
    }

    public function index(): JsonResponse
    {
        $answers = $this->answerService->getAllAnswers();
        return $this->successResponse(InterviewAnswerResource::collection($answers));
    }

    public function store(InterviewAnswerRequest $request): JsonResponse
    {
        $answer = $this->answerService->createAnswer($request->validated());
        return $this->successResponse(new InterviewAnswerResource($answer), 'Answer created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $answer = $this->answerService->getAnswerById($id);
        return $this->successResponse(new InterviewAnswerResource($answer));
    }

    public function update(InterviewAnswerRequest $request, int $id): JsonResponse
    {
        $answer = $this->answerService->getAnswerById($id);
        $this->authorize('update', $answer);

        $updated = $this->answerService->updateAnswer($answer, $request->validated());
        return $this->successResponse(new InterviewAnswerResource($updated), 'Answer updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $answer = $this->answerService->getAnswerById($id);
        $this->authorize('delete', $answer);

        $this->answerService->deleteAnswer($answer);
        return $this->successResponse(null, 'Answer deleted successfully');
    }
}