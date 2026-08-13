<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CertificateRequest;
use App\Http\Resources\CertificateResource;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;

class CertificateController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    public function index(): JsonResponse
    {
        $certificates = $this->certificateService->getAllCertificates();
        return $this->successResponse(CertificateResource::collection($certificates));
    }

    public function store(CertificateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $certificate = $this->certificateService->createCertificate($data);
        return $this->successResponse(new CertificateResource($certificate), 'Certificate created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $certificate = $this->certificateService->getCertificateById($id);
        return $this->successResponse(new CertificateResource($certificate));
    }

    public function update(CertificateRequest $request, int $id): JsonResponse
    {
        $certificate = $this->certificateService->getCertificateById($id);
        $this->authorize('update', $certificate);

        $updated = $this->certificateService->updateCertificate($certificate, $request->validated());
        return $this->successResponse(new CertificateResource($updated), 'Certificate updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $certificate = $this->certificateService->getCertificateById($id);
        $this->authorize('delete', $certificate);

        $this->certificateService->deleteCertificate($certificate);
        return $this->successResponse(null, 'Certificate deleted successfully');
    }
}