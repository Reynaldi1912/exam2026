@extends('layouts.app')

@section('title', 'Koreksi Ujian')

@section('content')
    <div class="mb-8 flex items-center justify-between sticky top-0 bg-gray-50 z-10 py-4 border-b border-gray-200">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.exams.results.index', $exam->id) }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Koreksi: {{ $attempt->user->name }}</h2>
                <div class="flex items-center gap-3 text-sm text-slate-500">
                    <span><i class="fa-regular fa-clock mr-1"></i> {{ $attempt->start_time->format('d M Y, H:i') }}</span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    <span class="font-bold text-blue-600">Total Nilai: {{ number_format($attempt->score, 1) }}</span>
                </div>
            </div>
        </div>
        
        <button type="submit" form="gradingForm" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fa-solid fa-save"></i> Simpan Nilai
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3 border border-green-100">
            <i class="fa-solid fa-check-circle text-xl"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div x-data="{ tab: 'manual' }">
        <!-- Tabs -->
        <div class="flex gap-4 mb-6 border-b border-slate-200">
            <button @click="tab = 'manual'" 
                    :class="tab === 'manual' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="pb-3 text-sm font-bold border-b-2 transition-colors flex items-center gap-2">
                Koreksi Manual (Esai)
                <span class="bg-slate-100 px-2 py-0.5 rounded-full text-xs text-slate-600">{{ $manualQuestions->count() }}</span>
            </button>
            <button @click="tab = 'auto'" 
                    :class="tab === 'auto' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="pb-3 text-sm font-bold border-b-2 transition-colors flex items-center gap-2">
                Nilai Otomatis (Pilihan Ganda dll)
                <span class="bg-slate-100 px-2 py-0.5 rounded-full text-xs text-slate-600">{{ $autoQuestions->count() }}</span>
            </button>
        </div>

        <form id="gradingForm" action="{{ route('admin.exams.results.update', ['exam' => $exam->id, 'attempt' => $attempt->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="pb-20">
                <!-- Manual Tab -->
                <div x-show="tab === 'manual'" class="space-y-6 animate-fade-in">
                    @forelse($manualQuestions as $question)
                        @include('admin.exams.results._question_card', ['question' => $question])
                    @empty
                        <div class="text-center py-12 text-slate-400 bg-white rounded-2xl border border-slate-200 border-dashed">
                            <i class="fa-solid fa-check-double text-3xl mb-3 opacity-20"></i>
                            <p>Tidak ada soal esai yang perlu dikoreksi manual.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Auto Tab -->
                <div x-show="tab === 'auto'" class="space-y-6 animate-fade-in" style="display: none;">
                    @forelse($autoQuestions as $question)
                        @include('admin.exams.results._question_card', ['question' => $question])
                    @empty
                        <div class="text-center py-12 text-slate-400 bg-white rounded-2xl border border-slate-200 border-dashed">
                            <p>Tidak ada soal otomatis.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </form>
    </div>
@endsection
