<?php

namespace App\Services;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Collection;

class CertificateService
{
    public function getAllCertificates(): Collection
    {
        return Certificate::all();
    }

    public function getCertificateById(int $id): Certificate
    {
        return Certificate::findOrFail($id);
    }

    public function createCertificate(array $data): Certificate
    {
        return Certificate::create($data);
    }

    public function updateCertificate(Certificate $certificate, array $data): Certificate
    {
        $certificate->update($data);
        return $certificate;
    }

    public function deleteCertificate(Certificate $certificate): bool
    {
        return $certificate->delete();
    }

    public function getCertificatesByUser(int $userId): Collection
    {
        return Certificate::where('user_id', $userId)->get();
    }
}