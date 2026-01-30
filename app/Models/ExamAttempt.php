<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'exam_id', 'question_order', 'doubt_questions', 'start_time', 'end_time', 'score'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'question_order' => 'array',
        'doubt_questions' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
