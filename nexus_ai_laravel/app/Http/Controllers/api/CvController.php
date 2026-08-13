<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CvRequest;
use App\Http\Resources\CvResource;
use App\Services\CvService;
use Illuminate\Http\JsonResponse;

class CvController extends Controller
{
    protected CvService $cvService;

    public function __construct(CvService $cvService)
    {
        $this->cvService = $cvService;
    }

    public function index(): JsonResponse
    {
        $cvs = $this->cvService->getAllCvs();
        return $this->successResponse(CvResource::collection($cvs));
    }

    public function store(CvRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['content'] = $request->input('content', ''); // سيتم توليده لاحقاً بواسطة AI
        $data['generated_at'] = now();

        $cv = $this->cvService->createCv($data);
        return $this->successResponse(new CvResource($cv), 'CV created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $cv = $this->cvService->getCvById($id);
        return $this->successResponse(new CvResource($cv));
    }

    public function update(CvRequest $request, int $id): JsonResponse
    {
        $cv = $this->cvService->getCvById($id);
        $this->authorize('update', $cv);

        $updated = $this->cvService->updateCv($cv, $request->validated());
        return $this->successResponse(new CvResource($updated), 'CV updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $cv = $this->cvService->getCvById($id);
        $this->authorize('delete', $cv);

        $this->cvService->deleteCv($cv);
        return $this->successResponse(null, 'CV deleted successfully');
    }
}