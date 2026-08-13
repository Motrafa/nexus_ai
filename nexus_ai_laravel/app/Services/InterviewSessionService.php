<?php

namespace App\Services;

use App\Models\InterviewSession;
use Illuminate\Database\Eloquent\Collection;

class InterviewSessionService
{
    public function getAllSessions(): Collection
    {
        return InterviewSession::all();
    }

    public function getSessionById(int $id): InterviewSession
    {
        return InterviewSession::findOrFail($id);
    }

    public function createSession(array $data): InterviewSession
    {
        return InterviewSession::create($data);
    }

    public function updateSession(InterviewSession $session, array $data): InterviewSession
    {
        $session->update($data);
        return $session;
    }

    public function deleteSession(InterviewSession $session): bool
    {
        return $session->delete();
    }

    public function getSessionsByUser(int $userId): Collection
    {
        return InterviewSession::where('user_id', $userId)->get();
    }
}