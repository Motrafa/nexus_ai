<?php

namespace App\Policies;

use App\Models\CareerScore;
use App\Models\User;

class CareerScorePolicy
{
    public function update(User $user, CareerScore $careerScore): bool
    {
        return $user->id === $careerScore->user_id;
    }

    public function delete(User $user, CareerScore $careerScore): bool
    {
        return $user->id === $careerScore->user_id;
    }
}