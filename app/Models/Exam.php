<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'grading_weights',
        'start_time',
        'end_time',
        'duration_minutes',
        'is_active',
        'randomize_questions',
        'token',
        'show_score',
        'show_rank',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean',
        'randomize_questions' => 'boolean',
        'show_score' => 'boolean',
        'show_rank' => 'boolean',
        'grading_weights' => 'array',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'exam_user');
    }
}
