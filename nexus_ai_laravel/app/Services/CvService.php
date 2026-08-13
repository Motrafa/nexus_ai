<?php

namespace App\Services;

use App\Models\Cv;
use Illuminate\Database\Eloquent\Collection;

class CvService
{
    public function getAllCvs(): Collection
    {
        return Cv::all();
    }

    public function getCvById(int $id): Cv
    {
        return Cv::findOrFail($id);
    }

    public function createCv(array $data): Cv
    {
        return Cv::create($data);
    }

    public function updateCv(Cv $cv, array $data): Cv
    {
        $cv->update($data);
        return $cv;
    }

    public function deleteCv(Cv $cv): bool
    {
        return $cv->delete();
    }

    public function getCvsByUser(int $userId): Collection
    {
        return Cv::where('user_id', $userId)->get();
    }
}