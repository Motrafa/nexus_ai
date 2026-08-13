<?php

namespace App\Policies;

use App\Models\InterviewAnswer;
use App\Models\User;

class InterviewAnswerPolicy
{
    public function update(User $user, InterviewAnswer $answer): bool
    {
        // التحقق من أن المستخدم يملك الجلسة التي تنتمي إليها الإجابة
        return $user->id === $answer->session->user_id;
    }

    public function delete(User $user, InterviewAnswer $answer): bool
    {
        return $user->id === $answer->session->user_id;
    }
}