<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\ExamController::class, 'dashboard'])->name('dashboard');
    
    // Exam Management
    Route::resource('exams', \App\Http\Controllers\Admin\ExamController::class);
    Route::get('exams/{exam}/questions', [\App\Http\Controllers\Admin\QuestionController::class, 'index'])->name('exams.questions.index');
    Route::get('exams/{exam}/questions/create', [\App\Http\Controllers\Admin\QuestionController::class, 'create'])->name('exams.questions.create');
    Route::post('exams/{exam}/questions', [\App\Http\Controllers\Admin\QuestionController::class, 'store'])->name('exams.questions.store');
    Route::get('exams/{exam}/questions/{question}/edit', [\App\Http\Controllers\Admin\QuestionController::class, 'edit'])->name('exams.questions.edit');
    Route::put('exams/{exam}/questions/{question}', [\App\Http\Controllers\Admin\QuestionController::class, 'update'])->name('exams.questions.update');
    Route::delete('exams/{exam}/questions/{question}', [\App\Http\Controllers\Admin\QuestionController::class, 'destroy'])->name('exams.questions.destroy');
    Route::get('exams/{exam}/participants', [\App\Http\Controllers\Admin\ExamController::class, 'participants'])->name('exams.participants');
    Route::post('exams/{exam}/participants', [\App\Http\Controllers\Admin\ExamController::class, 'assignParticipants'])->name('exams.participants.store');
    Route::post('exams/{exam}/reset/{user}', [\App\Http\Controllers\Admin\ExamController::class, 'resetAttempt'])->name('exams.participants.reset');
    
    // Exam Results & Grading
    Route::get('/results', [\App\Http\Controllers\Admin\ExamResultController::class, 'listExams'])->name('results.index');
    Route::get('exams/{exam}/results', [\App\Http\Controllers\Admin\ExamResultController::class, 'index'])->name('exams.results.index');
    Route::get('exams/{exam}/results/{attempt}', [\App\Http\Controllers\Admin\ExamResultController::class, 'show'])->name('exams.results.show');
    Route::put('exams/{exam}/results/{attempt}', [\App\Http\Controllers\Admin\ExamResultController::class, 'update'])->name('exams.results.update');

    // Question Bank
    Route::resource('question-banks', \App\Http\Controllers\Admin\QuestionBankController::class);
    Route::resource('question-banks.questions', \App\Http\Controllers\Admin\BankQuestionController::class);
    Route::get('exams/{exam}/import-questions', [\App\Http\Controllers\Admin\QuestionBankController::class, 'showImportForm'])->name('exams.import_questions.create');
    Route::post('exams/{exam}/import-questions', [\App\Http\Controllers\Admin\QuestionBankController::class, 'importQuestions'])->name('exams.import_questions');
    
    // Questions Management
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

// Student Routes
Route::middleware(['auth', 'role:participant'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Student\ExamController::class, 'index'])->name('dashboard');
    Route::get('/history', [\App\Http\Controllers\Student\ExamController::class, 'history'])->name('exam.history');
    
    Route::post('/exam/{exam}/start', [\App\Http\Controllers\Student\ExamController::class, 'start'])->name('exam.start');
    Route::get('/exam/{exam}', [\App\Http\Controllers\Student\ExamController::class, 'show'])->name('exam.show');
    Route::post('/exam/{exam}/save-answer', [\App\Http\Controllers\Student\ExamController::class, 'saveAnswer'])->name('exam.saveAnswer');
    Route::post('/exam/{exam}/toggle-doubt', [\App\Http\Controllers\Student\ExamController::class, 'toggleDoubt'])->name('exam.toggleDoubt');
    Route::post('/exam/{exam}/violation', [\App\Http\Controllers\Student\ExamController::class, 'logViolation'])->name('exam.violation');
    Route::post('/exam/{exam}/submit', [\App\Http\Controllers\Student\ExamController::class, 'submit'])->name('exam.submit');
});
