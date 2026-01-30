<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allExams = \App\Models\Exam::withCount(['questions', 'attempts'])->latest()->get();
        
        $activeExams = $allExams->filter(function ($exam) {
            return is_null($exam->end_time) || $exam->end_time->isFuture();
        });

        $expiredExams = $allExams->filter(function ($exam) {
            return !is_null($exam->end_time) && $exam->end_time->isPast();
        });

        return view('admin.exams.index', compact('activeExams', 'expiredExams'));
    }

    public function dashboard()
    {
        $totalExams = \App\Models\Exam::count();
        $totalStudents = \App\Models\User::where('role', 'participants')->count(); // Adjust role name if needed
        $activeExamsCount = \App\Models\Exam::where('is_active', true)->count();

        return view('admin.dashboard', compact('totalExams', 'totalStudents', 'activeExamsCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.exams.create');
    }

    public function store(Request $request)
    {
        // Check Timing Mode
        if ($request->timing_mode === 'fixed') {
             // Validate Dates first
            $request->validate([
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
            ]);
            
            // Calculate Duration dynamically
            $start = \Carbon\Carbon::parse($request->start_time);
            $end = \Carbon\Carbon::parse($request->end_time);
            $request->merge(['duration_minutes' => $end->diffInMinutes($start)]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:1',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'is_active' => 'required|boolean',
            'randomize_questions' => 'nullable|boolean',
            'show_score' => 'nullable|boolean',
            'show_rank' => 'nullable|boolean',
        ]);
        
        // Handle defaults
        $validated['show_score'] = $request->boolean('show_score');
        $validated['show_rank'] = $request->boolean('show_rank');
        $validated['randomize_questions'] = $request->boolean('randomize_questions');

        \App\Models\Exam::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Ujian berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Exam $exam)
    {
        return view('admin.exams.edit', compact('exam'));
    }



    public function update(Request $request, \App\Models\Exam $exam)
    {
        // Check Timing Mode
        if ($request->timing_mode === 'fixed') {
             $request->validate([
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
            ]);
            
            $start = \Carbon\Carbon::parse($request->start_time);
            $end = \Carbon\Carbon::parse($request->end_time);
            $request->merge(['duration_minutes' => $end->diffInMinutes($start)]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:1',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'is_active' => 'required|boolean',
            'randomize_questions' => 'nullable|boolean',
            'show_score' => 'nullable|boolean',
            'show_rank' => 'nullable|boolean',
            'grading_weights' => 'nullable|array',
            'grading_weights.*' => 'numeric|min:0',
        ]);

        // Handle checkbox inputs (if unchecked they are missing)
        $validated['show_score'] = $request->boolean('show_score');
        $validated['show_rank'] = $request->boolean('show_rank');
        $validated['randomize_questions'] = $request->boolean('randomize_questions');

        $exam->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Ujian berhasil diperbarui!');
    }

    public function participants(\App\Models\Exam $exam)
    {
        // Get active participants with their specific exam attempt
        $students = \App\Models\User::where('role', 'participant')
            ->orderBy('name')
            ->with(['attempts' => function($q) use ($exam) {
                $q->where('exam_id', $exam->id);
            }])
            ->get();
            
        // Get assigned user IDs
        $assignedIds = $exam->participants->pluck('id')->toArray();
        
        return view('admin.exams.participants', compact('exam', 'students', 'assignedIds'));
    }

    public function resetAttempt(\App\Models\Exam $exam, \App\Models\User $user)
    {
        $attempt = \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->first();
            
        if ($attempt) {
            // Delete associated answers explicitly if needed, or rely on cascade
            // Assuming cascade, but let's be safe if model relation exists
            // $attempt->answers()->delete(); 
            $attempt->delete();
            
            return back()->with('success', 'Status ujian siswa berhasil direset. Siswa dapat mengerjakan ulang.');
        }
        
        return back()->with('error', 'Data ujian tidak ditemukan untuk siswa ini.');
    }

    public function assignParticipants(Request $request, \App\Models\Exam $exam)
    {
        $exam->participants()->sync($request->participants ?? []); // Sync array of IDs, clear if empty
        return redirect()->route('admin.exams.participants', $exam->id)->with('success', 'Peserta ujian berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Ujian berhasil dihapus!');
    }
}
