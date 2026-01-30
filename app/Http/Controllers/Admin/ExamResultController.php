<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    /**
     * Display list of exams for result selection (Main Menu)
     */
    public function listExams()
    {
        $exams = Exam::withCount(['attempts', 'questions'])->latest()->get();
        return view('admin.exams.results.exam_list', compact('exams'));
    }

    /**
     * Display listing of attempts for an exam
     */
    public function index(Exam $exam)
    {
        $attempts = ExamAttempt::where('exam_id', $exam->id)
            ->with(['user'])
            ->orderByDesc('score')
            ->get();
            
        return view('admin.exams.results.index', compact('exam', 'attempts'));
    }

    /**
     * Show grading interface for an attempt
     */
    public function show(Exam $exam, ExamAttempt $attempt)
    {
        // Ensure attempt belongs to exam
        if($attempt->exam_id !== $exam->id) abort(404);

        $attempt->load(['user', 'answers']);
        
        // Use question order from attempt if exists, otherwise fallback to exam questions
        // Admin viewing: Sort by ID for consistent ordering
        $questions = $exam->questions->sortBy('id');
        
        // Separate for tabs
        $manualQuestions = $questions->filter(fn($q) => in_array($q->type, ['essay', 'short_essay']));
        $autoQuestions = $questions->filter(fn($q) => !in_array($q->type, ['essay', 'short_essay']));

        // Map answers by question ID for easy access in view
        $userAnswers = $attempt->answers->keyBy('question_id');

        return view('admin.exams.results.show', compact('exam', 'attempt', 'questions', 'manualQuestions', 'autoQuestions', 'userAnswers'));
    }

    /**
     * Update grades for an attempt
     */
    public function update(Request $request, Exam $exam, ExamAttempt $attempt)
    {
        if($attempt->exam_id !== $exam->id) abort(404);

        $data = $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0',
        ]);

        $totalScore = 0;

        foreach ($data['scores'] as $questionId => $score) {
            // Find or create answer record (create might be needed if they skipped it but admin awards points?)
            // Usually we only update existing, but let's see. If answer doesn't exist, we might need to create empty one?
            // For now, let's assume we update existing or create if question exists.
            
            $score = (float) $score;
            
            Answer::updateOrCreate(
                ['exam_attempt_id' => $attempt->id, 'question_id' => $questionId],
                ['score_obtained' => $score] // We don't change 'answer' content, just score
            );

            $totalScore += $score;
        }

        // Update total score
        $attempt->update(['score' => $totalScore]);

        return redirect()->route('admin.exams.results.index', $exam->id)
            ->with('success', 'Nilai berhasil diperbarui. Total Nilai: ' . $totalScore);
    }
}
