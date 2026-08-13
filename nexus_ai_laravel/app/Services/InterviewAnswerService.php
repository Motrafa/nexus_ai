<?php

namespace App\Services;

use App\Models\InterviewAnswer;
use Illuminate\Database\Eloquent\Collection;

class InterviewAnswerService
{
    public function getAllAnswers(): Collection
    {
        return InterviewAnswer::all();
    }

    public function getAnswerById(int $id): InterviewAnswer
    {
        return InterviewAnswer::findOrFail($id);
    }

    public function createAnswer(array $data): InterviewAnswer
    {
        return InterviewAnswer::create($data);
    }

    public function updateAnswer(InterviewAnswer $answer, array $data): InterviewAnswer
    {
        $answer->update($data);
        return $answer;
    }

    public function deleteAnswer(InterviewAnswer $answer): bool
    {
        return $answer->delete();
    }

    public function getAnswersBySession(int $sessionId): Collection
    {
        return InterviewAnswer::where('session_id', $sessionId)->get();
    }
}