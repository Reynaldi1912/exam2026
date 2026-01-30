<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuestionBankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banks = \App\Models\QuestionBank::where('user_id', auth()->id())
            ->withCount('questions')
            ->latest()
            ->get();
            
        return view('admin.question_banks.index', compact('banks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.question_banks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $bank = \App\Models\QuestionBank::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'description' => $data['description'],
        ]);

        return redirect()->route('admin.question-banks.index')->with('success', 'Bank Soal berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\QuestionBank $questionBank)
    {
        if ($questionBank->user_id !== auth()->id()) abort(403);
        
        $questionBank->load('questions.options');
        return view('admin.question_banks.show', compact('questionBank'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\QuestionBank $questionBank)
    {
        if ($questionBank->user_id !== auth()->id()) abort(403);
        
        $questionBank->delete();
        return redirect()->route('admin.question-banks.index')->with('success', 'Bank Soal berhasil dihapus.');
    }

    public function showImportForm(\App\Models\Exam $exam)
    {
        $banks = \App\Models\QuestionBank::where('user_id', auth()->id())
            ->with(['questions.options']) // Eager load questions and options
            ->latest()
            ->get();
            
        return view('admin.exams.import_questions', compact('exam', 'banks'));
    }

    /**
     * Import questions from Bank to Exam
     */
    public function importQuestions(Request $request, \App\Models\Exam $exam)
    {
        $request->validate([
            'bank_question_ids' => 'required|array',
            'bank_question_ids.*' => 'exists:bank_questions,id',
            'import_mode' => 'required|in:add,replace',
        ]);

        // If Replace Mode, delete existing questions first
        if ($request->import_mode === 'replace') {
            // Delete questions (Options should cascade delete if DB is set up right, but normally application level delete is safer or model event)
            // Assuming no constraint issues, iterating delete to trigger model events if any
            foreach($exam->questions as $q) {
                // Manually delete options first if not using cascade on delete at DB level
                $q->options()->delete(); 
                $q->delete();
            }
        }

        $count = 0;
        foreach ($request->bank_question_ids as $bqId) {
            $bq = \App\Models\BankQuestion::with('options')->find($bqId);
            
            // Replicate Question
            $newQ = \App\Models\Question::create([
                'exam_id' => $exam->id,
                'type' => $bq->type, // Enum should match
                'content' => $bq->content,
                'score' => $bq->score,
            ]);

            // Replicate Options
            foreach ($bq->options as $bo) {
                \App\Models\Option::create([
                    'question_id' => $newQ->id,
                    'content' => $bo->content,
                    'is_correct' => $bo->is_correct,
                    'matching_pair' => $bo->matching_pair,
                ]);
            }
            $count++;
        }

        $msg = $request->import_mode === 'replace' 
            ? "Berhasil mengganti soal dengan $count soal baru dari bank."
            : "$count soal berhasil ditambahkan ke ujian.";

        return redirect()->route('admin.exams.questions.index', $exam->id)->with('success', $msg);
    }
}
