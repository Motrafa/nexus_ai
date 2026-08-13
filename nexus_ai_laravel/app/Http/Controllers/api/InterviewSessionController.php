<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InterviewSessionRequest;
use App\Http\Resources\InterviewSessionResource;
use App\Services\InterviewSessionService;
use Illuminate\Http\JsonResponse;

class InterviewSessionController extends Controller
{
    protected InterviewSessionService $sessionService;

    public function __construct(InterviewSessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    public function index(): JsonResponse
    {
        $sessions = $this->sessionService->getAllSessions();
        return $this->successResponse(InterviewSessionResource::collection($sessions));
    }

    public function store(InterviewSessionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $session = $this->sessionService->createSession($data);
        return $this->successResponse(new InterviewSessionResource($session), 'Session created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $session = $this->sessionService->getSessionById($id);
        return $this->successResponse(new InterviewSessionResource($session));
    }

    public function update(InterviewSessionRequest $request, int $id): JsonResponse
    {
        $session = $this->sessionService->getSessionById($id);
        $this->authorize('update', $session);

        $updated = $this->sessionService->updateSession($session, $request->validated());
        return $this->successResponse(new InterviewSessionResource($updated), 'Session updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $session = $this->sessionService->getSessionById($id);
        $this->authorize('delete', $session);

        $this->sessionService->deleteSession($session);
        return $this->successResponse(null, 'Session deleted successfully');
    }
}