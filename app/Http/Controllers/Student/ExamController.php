<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Dashboard: Only Active Exams that are NOT finished by user
        $exams = \App\Models\Exam::where('is_active', true)
            ->whereHas('participants', function($q) use ($user) {
                $q->where('users.id', $user->id);
            })
            // Exclude finished attempts
            ->whereDoesntHave('attempts', function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->whereNotNull('end_time');
            })
            ->with(['attempts' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            }])
            ->latest()
            ->get();

        return view('student.dashboard', compact('exams'));
    }

    public function history()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // History: Only Exams that ARE finished by user
        $exams = \App\Models\Exam::whereHas('attempts', function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->whereNotNull('end_time');
            })
            ->with(['attempts' => function($q) use ($user) {
                $q->where('user_id', $user->id);
            }])
            ->latest()
            ->get();

        return view('student.history', compact('exams'));
    }

    public function start(\App\Models\Exam $exam)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Check if already started
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();
            
        if (!$attempt) {
            // Check window again just in case
            if ($exam->start_time && now() < $exam->start_time) {
                return redirect()->back()->with('error', 'Ujian belum dimulai.');
            }
            if ($exam->end_time && now() > $exam->end_time) {
                return redirect()->back()->with('error', 'Ujian sudah berakhir.');
            }

            // Generate question order at start time (only once!)
            $questionOrder = null;
            if ($exam->randomize_questions) {
                $exam->load('questions');
                $shuffled = $exam->questions->pluck('id')->shuffle()->values()->toArray();
                $questionOrder = $shuffled;
            }

            \App\Models\ExamAttempt::create([
                'user_id' => $user->id,
                'exam_id' => $exam->id,
                'question_order' => $questionOrder,
                'start_time' => now(),
            ]);
        }
        
        return redirect()->route('student.exam.show', $exam->id);
    }

    public function show(\App\Models\Exam $exam)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        // 1. Check Attempt Existence (Security: No URL access without starting)
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$attempt) {
            return redirect()->route('student.dashboard')->with('error', 'Silakan klik tombol Mulai Ujian dari dashboard untuk merekam waktu mulai.');
        }

        // 2. Check if already finished
        if ($attempt->end_time) {
             $rank = \App\Models\ExamAttempt::where('exam_id', $exam->id)
                 ->where('score', '>', $attempt->score)
                 ->count() + 1;
             
             $totalParticipants = \App\Models\ExamAttempt::where('exam_id', $exam->id)->count();

             return view('student.exam.result', compact('exam', 'attempt', 'rank', 'totalParticipants'));
        }

        // 3. Calculate Remaining Time (Server-side source of truth)
        $elapsedSeconds = now()->diffInSeconds($attempt->start_time);
        $totalSeconds = $exam->duration_minutes * 60;
        $remainingSeconds = max(0, $totalSeconds - $elapsedSeconds);

        // 4. Check Global End Time limit
        if ($exam->end_time) {
            $secondsUntilClose = now()->diffInSeconds($exam->end_time, false);
            // Valid if $secondsUntilClose is positive. If negative, exam closed.
            if ($secondsUntilClose <= 0) {
                 return redirect()->route('student.dashboard')->with('error', 'Waktu ujian telah berakhir.');
            }
            $remainingSeconds = min($remainingSeconds, $secondsUntilClose);
        }
        
        $exam->load(['questions.options']);
        
        if ($exam->randomize_questions) {
            $order = $attempt->question_order; // Already an array due to model cast

            if (!empty($order) && is_array($order)) {
                // Sort by persisted order (set at exam start)
                $questions = $exam->questions->sortBy(function($model) use ($order) {
                    $pos = array_search($model->id, $order);
                    return $pos === false ? 9999 : $pos;
                })->values();
                $exam->setRelation('questions', $questions);
            }
            // No else needed - order should always exist from start()
        }

        // 5. Get Existing Answers for this Attempt (Robust Filtering)
        $allAnswers = \App\Models\Answer::where('exam_attempt_id', $attempt->id)->get();
        
        $userAnswers = [];
        $existingAnswers = []; // Keep this for sidebar logic (Simple IDs)

        foreach ($allAnswers as $ans) {
            $val = $ans->answer;
            
            // 1. Strict null/empty check
            if (is_null($val) || trim($val) === '') continue;
            
            // 2. Filter out explicit string "null" (common JS/JSON artifact)
            if (strtolower(trim($val)) === 'null') continue;

            $decoded = $val;
            $hasContent = false;

            // Check for JSON types
            if (str_starts_with($val, '[') || str_starts_with($val, '{')) {
                $json = json_decode($val, true);
                
                // If invalid JSON, treat as raw string (handled above) 
                // OR if empty array/object
                if (empty($json)) continue;
                
                // Deep checking for array of nulls/empties
                if (is_array($json)) {
                     foreach ($json as $k => $v) {
                         if (is_array($v)) {
                             if (!empty($v)) $hasContent = true;
                         } else {
                             // Recursive string check
                             if (!is_null($v) && trim($v) !== '' && strtolower(trim($v)) !== 'null') {
                                 $hasContent = true;
                             }
                         }
                     }
                } else {
                    // It's a non-array JSON value (e.g. number or boolean)
                    $hasContent = true;
                }
                $decoded = $json;
            } else {
                // Basic string already passed the initial "null" check
                $hasContent = true;
            }

            if ($hasContent) {
                $userAnswers[$ans->question_id] = $decoded;
                $existingAnswers[] = $ans->question_id;
            }
        }



        $doubtQuestions = $attempt->doubt_questions ?? [];

        return view('student.exam.show', compact('exam', 'remainingSeconds', 'existingAnswers', 'userAnswers', 'doubtQuestions'));
    }

    /**
     * Toggle doubt status for a question (AJAX)
     */
    public function toggleDoubt(\Illuminate\Http\Request $request, \App\Models\Exam $exam)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$attempt || $attempt->end_time) {
            return response()->json(['success' => false, 'message' => 'Ujian tidak valid'], 400);
        }

        $qIdx = $request->input('q_index'); // 1-based index from UI
        if (!$qIdx) {
            return response()->json(['success' => false], 400);
        }

        // Manage doubt array
        $doubts = $attempt->doubt_questions ?? [];
        if (!is_array($doubts)) $doubts = [];

        // Check if exists
        $index = array_search($qIdx, $doubts);

        $status = 'removed';
        if ($index !== false) {
            // Remove
            array_splice($doubts, $index, 1);
        } else {
            // Add
            $doubts[] = $qIdx;
            // Ensure unique just in case
            $doubts = array_unique($doubts);
            // Sort
            sort($doubts);
            $status = 'added';
        }

        $attempt->doubt_questions = array_values($doubts);
        $attempt->save();

        return response()->json(['success' => true, 'status' => $status, 'doubts' => $attempt->doubt_questions]);
    }

    /**
     * Auto-save a single answer (AJAX)
     */
    public function saveAnswer(\Illuminate\Http\Request $request, \App\Models\Exam $exam)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$attempt || $attempt->end_time) {
            return response()->json(['success' => false, 'message' => 'Ujian tidak valid'], 400);
        }

        $questionId = $request->input('question_id');
        $answer = $request->input('answer');
        
        // Prepare answer data
        $answerData = null;
        $hasAnswer = false;
        
        if (is_array($answer)) {
            // Handle complex types (checkboxes, matching)
            $filtered = array_filter($answer, fn($v) => !is_null($v) && trim($v) !== '');
            if (!empty($filtered)) {
                $hasAnswer = true;
                $answerData = json_encode($answer);
            }
        } else {
            // Handle simple types (radio, text)
            if (!is_null($answer) && trim($answer) !== '') {
                $hasAnswer = true;
                $answerData = $answer;
            }
        }

        $criteria = [
            'exam_attempt_id' => $attempt->id,
            'question_id' => $questionId,
        ];

        if ($hasAnswer) {
            \App\Models\Answer::updateOrCreate($criteria, [
                'answer' => $answerData,
                'is_correct' => false, // Will be calculated on final submit
                'score_obtained' => 0,
            ]);
        } else {
            // Remove answer if cleared
            \App\Models\Answer::where($criteria)->delete();
        }

        return response()->json(['success' => true, 'saved' => $hasAnswer]);
    }

    public function submit(\Illuminate\Http\Request $request, \App\Models\Exam $exam)
    {
        // ... (existing submit logic) ...
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Find Attempt
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$attempt) {
             return redirect()->route('student.dashboard')->with('error', 'Data ujian tidak ditemukan.');
        }

        // Prevent resubmission
        if ($attempt->end_time) {
             return redirect()->route('student.dashboard')->with('error', 'Ujian sudah disubmit sebelumnya.');
        }
        
        $attempt->update(['end_time' => now()]);

        $totalScore = 0;
        $activeQuestions = $exam->questions;

        foreach ($activeQuestions as $question) {
            $inputAnswer = $request->input('answers.' . $question->id);
            $isCorrect = false;
            $scoreObtained = 0;
            $hasAnswer = false;
            $answerData = null;

            // 1. Evaluate Logic & Prepare Data
            if ($question->type === 'multiple_choice' || $question->type === 'true_false') {
                if (!is_null($inputAnswer) && $inputAnswer !== '') {
                    $hasAnswer = true;
                    $correctOption = $question->options->where('is_correct', true)->first();
                    if ($correctOption && $inputAnswer == $correctOption->id) {
                        $isCorrect = true;
                        $scoreObtained = $question->score;
                    }
                    $answerData = $inputAnswer;
                }

            } elseif ($question->type === 'complex_multiple_choice') {
                $userSelectedIds = is_array($inputAnswer) ? $inputAnswer : [];
                if (!empty($userSelectedIds)) {
                    $hasAnswer = true;
                    $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->toArray();
                    
                    if (count($userSelectedIds) === count($correctOptionIds) && !array_diff($userSelectedIds, $correctOptionIds)) {
                        $isCorrect = true;
                        $scoreObtained = $question->score;
                    }
                    $answerData = json_encode($userSelectedIds);
                }

            } elseif ($question->type === 'matching') {
                $userMatches = is_array($inputAnswer) ? $inputAnswer : [];
                // Check if at least one pair is selected
                $hasValidMatch = false;
                foreach ($userMatches as $k => $v) {
                    if (!empty($v)) $hasValidMatch = true;
                }

                if ($hasValidMatch) {
                    $hasAnswer = true;
                    $totalPairs = $question->options->count();
                    $correctMatches = 0;
                    
                    foreach ($question->options as $option) {
                        if (isset($userMatches[$option->id])) {
                            if (trim($userMatches[$option->id]) === trim($option->matching_pair)) {
                                $correctMatches++;
                            }
                        }
                    }
                    
                    if ($totalPairs > 0) {
                        $scoreObtained = ($correctMatches / $totalPairs) * $question->score;
                        $scoreObtained = round($scoreObtained, 2);
                    }
                    
                    $isCorrect = ($correctMatches === $totalPairs);
                    $answerData = json_encode($userMatches);
                }

            } elseif ($question->type === 'essay') {
                if (!is_null($inputAnswer) && trim($inputAnswer) !== '') {
                    $hasAnswer = true;
                    $answerData = $inputAnswer;
                }
            }

            // 2. Database Action
            $criteria = [
                'exam_attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ];

            if ($hasAnswer) {
                \App\Models\Answer::updateOrCreate($criteria, [
                    'answer' => $answerData,
                    'is_correct' => $isCorrect,
                    'score_obtained' => $scoreObtained,
                ]);
            } else {
                // Cleanup: If user cleared answer, remove from DB so it shows White/Unanswered
                \App\Models\Answer::where($criteria)->delete();
            }

            $totalScore += $scoreObtained;
        }

        $attempt->update(['score' => $totalScore]);

        return redirect()->route('student.exam.show', $exam->id)->with('success', 'Ujian selesai!');
    }

    /**
     * Log violation (tab switch/blur)
     */
    public function logViolation(\Illuminate\Http\Request $request, \App\Models\Exam $exam)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $attempt = \App\Models\ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$attempt || $attempt->end_time) {
            return response()->json(['success' => false], 400);
        }

        // Increment local counter
        $attempt->increment('violation_count');
        
        // Notify Admins
        $admins = \App\Models\User::where('role', 'admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\ExamViolationNotification($exam, $user));

        return response()->json(['success' => true, 'count' => $attempt->violation_count]);
    }
}
