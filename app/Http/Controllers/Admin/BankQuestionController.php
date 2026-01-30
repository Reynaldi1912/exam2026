<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BankQuestionController extends Controller
{
    public function create(\App\Models\QuestionBank $questionBank)
    {
        return view('admin.bank_questions.create', compact('questionBank'));
    }

    public function store(\Illuminate\Http\Request $request, \App\Models\QuestionBank $questionBank)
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
            'score' => 'nullable|numeric|min:0',
        ]);

        $question = $questionBank->questions()->create([
            'content' => $validated['content'],
            'type' => $validated['type'],
            'score' => $request->score ?? 5,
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
        }

        return redirect()->route('admin.question-banks.show', $questionBank->id)
            ->with('success', 'Soal berhasil ditambahkan ke Bank Soal!');
    }

    public function edit(\App\Models\QuestionBank $questionBank, \App\Models\BankQuestion $question)
    {
        $question->load('options');
        return view('admin.bank_questions.edit', compact('questionBank', 'question'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\QuestionBank $questionBank, \App\Models\BankQuestion $question)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:multiple_choice,complex_multiple_choice,true_false,essay,short_essay,matching',
            'score' => 'nullable|numeric|min:0',
        ]);

        $question->update([
            'content' => $validated['content'],
            'type' => $validated['type'],
            'score' => $request->score ?? 5,
        ]);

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
        }

        return redirect()->route('admin.question-banks.show', $questionBank->id)->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy(\App\Models\QuestionBank $questionBank, \App\Models\BankQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Soal dihapus dari Bank Soal');
    }
}
