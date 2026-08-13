<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewAnswer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'session_id',
        'question',
        'answer',
        'feedback',
        'score',
    ];

    // ========== العلاقات ==========

    /**
     * Get the interview session that owns the answer.
     */
    public function session()
    {
        return $this->belongsTo(InterviewSession::class);
    }
}