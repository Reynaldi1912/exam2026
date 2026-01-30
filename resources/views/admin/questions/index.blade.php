@extends('layouts.app')

@section('title', 'Kelola Soal: ' . $exam->title)

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Bank Soal</h2>
                <p class="text-slate-500">{{ $exam->title }} ({{ $exam->questions_count }} Soal)</p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.exams.import_questions.create', $exam->id) }}" class="bg-white border border-slate-200 text-slate-600 px-5 py-2.5 rounded-xl font-bold shadow-sm hover:bg-slate-50 transition flex items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-down"></i> Import Dari Bank
            </a>
            <a href="{{ route('admin.exams.questions.create', $exam->id) }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tambah Soal
            </a>
        </div>
    </div>

    @if($questions->count() > 0)
        <div class="space-y-4">
            @foreach($questions as $index => $question)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-sm font-bold">No. {{ $index + 1 }}</span>
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-semibold uppercase tracking-wide">{{ str_replace('_', ' ', $question->type) }}</span>
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-xs font-semibold uppercase tracking-wide border border-green-100">{{ $question->score }} Poin</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.exams.questions.edit', [$exam->id, $question->id]) }}" class="text-slate-400 hover:text-blue-600 transition"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.exams.questions.destroy', [$exam->id, $question->id]) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 transition"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                
                <div class="text-slate-700 mb-4 prose prose-sm max-w-none">
                    {!! Str::limit($question->content, 200) !!}
                </div>

                @if($question->options->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    @foreach($question->options as $option)
                    <div class="flex items-center gap-2 text-sm p-2 rounded-lg {{ $option->is_correct ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-slate-50 text-slate-500' }}">
                        @if($option->is_correct) <i class="fa-solid fa-check-circle text-green-500"></i> @else <i class="fa-regular fa-circle text-slate-300"></i> @endif
                        <div class="prose prose-sm max-w-none flex items-center gap-2">
                            {!! $option->content !!}
                            @if($option->matching_pair)
                                <i class="fa-solid fa-arrow-right text-slate-400 mx-2"></i>
                                <span class="font-bold">{!! $option->matching_pair !!}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-2xl">
                <i class="fa-solid fa-clipboard-question"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-700 mb-2">Belum ada soal</h3>
            <p class="text-slate-500 mb-6">Mulai tambahkan soal untuk ujian ini</p>
            <a href="{{ route('admin.exams.questions.create', $exam->id) }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i> Tambah Soal Pertama
            </a>
        </div>
    @endif
@endsection
