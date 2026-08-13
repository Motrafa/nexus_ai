<?php

namespace App\Providers;

use App\Models\CareerScore;
use App\Models\Certificate;
use App\Models\Cv;
use App\Models\InterviewAnswer;
use App\Models\InterviewSession;
use App\Models\Project;
use App\Models\Skill;
use App\Policies\CareerScorePolicy;
use App\Policies\CertificatePolicy;
use App\Policies\CvPolicy;
use App\Policies\InterviewAnswerPolicy;
use App\Policies\InterviewSessionPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\SkillPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Skill::class => SkillPolicy::class,
        Project::class => ProjectPolicy::class,
        Certificate::class => CertificatePolicy::class,
        Cv::class => CvPolicy::class,
        CareerScore::class => CareerScorePolicy::class,
        InterviewSession::class => InterviewSessionPolicy::class,
        InterviewAnswer::class => InterviewAnswerPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}