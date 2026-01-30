<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(\App\Models\Exam $exam)
    {
        $exam->load(['questions.options']);
        $questions = $exam->questions;
        return view('admin.questions.index', compact('exam', 'questions'));
    }

    public function create(\App\Models\Exam $exam)
    {
        return view('admin.questions.create', compact('exam'));
    }

    public function store(\Illuminate\Http\Request $request, \App\Models\Exam $exam)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:multiple_choice,complex_multiple_choice,true_false,essay,short_essay,matching',
            'options' => function ($attribute, $value, $fail) use ($request) {
                if (in_array($request->type, ['multiple_choice', 'complex_multiple_choice', 'matching'])) {
                    if (!is_array($value) || count($value) < 2) {
                        $fail('Minimal 2 opsi jawaban harus diisi untuk tipe soal ini.');
                    }
                }
            },
        ]);

        // Get default score from Exam settings or usage defaults
        $defaultWeight = 5; // Fallback
        if(isset($exam->grading_weights[$request->type])) {
            $defaultWeight = $exam->grading_weights[$request->type];
        }

        $question = $exam->questions()->create([
            'content' => $validated['content'],
            'type' => $validated['type'],
            'score' => $defaultWeight,
        ]);

        // Handle Options
        if ($request->type === 'multiple_choice') {
            foreach ($request->options as $key => $optionContent) {
                if (!empty($optionContent)) {
                    $question->options()->create([
                        'content' => $optionContent,
                        'is_correct' => $key == $request->correct_option
                    ]);
                }
            }
        } elseif ($request->type === 'complex_multiple_choice') {
            foreach ($request->options as $key => $optionContent) {
                if (!empty($optionContent)) {
                    $isCorrect = in_array($key, $request->correct_options ?? []);
                    $question->options()->create([
                        'content' => $optionContent,
                        'is_correct' => $isCorrect
                    ]);
                }
            }
        } elseif ($request->type === 'true_false') {
            $question->options()->create(['content' => 'Benar', 'is_correct' => $request->is_true == 1]);
            $question->options()->create(['content' => 'Salah', 'is_correct' => $request->is_true == 0]);
        } elseif ($request->type === 'matching') {
            // Handle Matching Pairs
            if (is_array($request->options)) {
                foreach ($request->options as $pair) {
                    if (!empty($pair['left']) && !empty($pair['right'])) {
                        $question->options()->create([
                            'content' => $pair['left'],
                            'matching_pair' => $pair['right'], // Correct pair
                            'is_correct' => true
                        ]);
                    }
                }
            }
        }

        return redirect()->route('admin.exams.questions.index', $exam->id)
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    public function edit(\App\Models\Exam $exam, \App\Models\Question $question)
    {
        $question->load('options');
        return view('admin.questions.edit', compact('exam', 'question'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Exam $exam, \App\Models\Question $question)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:multiple_choice,complex_multiple_choice,true_false,essay,short_essay,matching',
            'options' => function ($attribute, $value, $fail) use ($request) {
                if (in_array($request->type, ['multiple_choice', 'complex_multiple_choice', 'matching'])) {
                    if (!is_array($value) || count($value) < 2) {
                        $fail('Minimal 2 opsi jawaban harus diisi untuk tipe soal ini.');
                    }
                }
            },
        ]);

        $defaultWeight = $exam->grading_weights[$request->type] ?? 5;

        $question->update([
            'content' => $validated['content'],
            'type' => $validated['type'],
            // Preserve weight if manually edited later, but here we reset it if type changes? 
            // For now let's keep it simple: reset score if type changes
            'score' => $defaultWeight, 
        ]);

        // Handle Options Update: Easiest way is to delete old and re-create new
        // A more optimized way would be to sync, but IDs mismatch might be tricky with dynamic forms
        $question->options()->delete();

        if ($request->type === 'multiple_choice') {
            foreach ($request->options as $key => $optionContent) {
                if (!empty($optionContent)) {
                    $question->options()->create([
                        'content' => $optionContent,
                        'is_correct' => $key == $request->correct_option
                    ]);
                }
            }
        } elseif ($request->type === 'complex_multiple_choice') {
            foreach ($request->options as $key => $optionContent) {
                if (!empty($optionContent)) {
                    $isCorrect = in_array($key, $request->correct_options ?? []);
                    $question->options()->create([
                        'content' => $optionContent,
                        'is_correct' => $isCorrect
                    ]);
                }
            }
        } elseif ($request->type === 'true_false') {
            $question->options()->create(['content' => 'Benar', 'is_correct' => $request->is_true == 1]);
            $question->options()->create(['content' => 'Salah', 'is_correct' => $request->is_true == 0]);
        } elseif ($request->type === 'matching') {
            if (is_array($request->options)) {
                foreach ($request->options as $pair) {
                    if (!empty($pair['left']) && !empty($pair['right'])) {
                        $question->options()->create([
                            'content' => $pair['left'],
                            'matching_pair' => $pair['right'],
                            'is_correct' => true
                        ]);
                    }
                }
            }
        } else {
             // For Essay, no options needed (clearing them is correct)
        }

        return redirect()->route('admin.exams.questions.index', $exam->id)->with('success', 'Soal berhasil diperbarui!');
    }
    
    public function destroy(\App\Models\Exam $exam, \App\Models\Question $question)
    {
        $question->delete();
        return back()->with('success', 'Soal dihapus');
    }
}
