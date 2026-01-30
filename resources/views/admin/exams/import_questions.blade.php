@extends('layouts.app')

@section('title', 'Import Soal Dari Bank')

@section('content')
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.exams.questions.index', $exam->id) }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Import Soal ke Ujian</h2>
            <p class="text-slate-500">{{ $exam->title }}</p>
        </div>
    </div>

    @if($banks->count() > 0)
        <form action="{{ route('admin.exams.import_questions', $exam->id) }}" method="POST" x-data="{ selectedCount: 0 }">
            @csrf
            
            <div class="space-y-4 mb-24">
                @foreach($banks as $bank)
                <div x-data="{ open: false, allSelected: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between p-6 hover:bg-slate-50 transition text-left">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="fa-solid fa-database"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">{{ $bank->title }}</h3>
                                <p class="text-slate-500 text-sm">{{ $bank->questions->count() }} Soal • {{ $bank->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 transition-transform duration-300" :class="{ 'rotate-180': open }"></i>
                    </button>
                    
                    <div x-show="open" style="display: none;" class="border-t border-slate-100 bg-slate-50/50 p-6 space-y-4">
                        @if($bank->questions->count() > 0)
                        <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-2">
                            <label class="flex items-center gap-3 cursor-pointer font-bold text-slate-600 text-sm">
                                <input type="checkbox" x-model="allSelected" 
                                       @change="document.querySelectorAll('.bank-{{ $bank->id }}-checkbox').forEach(el => el.checked = allSelected); selectedCount = document.querySelectorAll('input[type=checkbox][name=\'bank_question_ids[]\']:checked').length"
                                       class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                                Pilih Semua ({{ $bank->questions->count() }})
                            </label>
                        </div>
                        @foreach($bank->questions as $question)
                        <label class="flex items-start gap-4 p-4 bg-white rounded-xl border border-slate-200 cursor-pointer hover:border-blue-300 transition group">
                            <div class="pt-1">
                                <input type="checkbox" name="bank_question_ids[]" value="{{ $question->id }}" 
                                       class="bank-{{ $bank->id }}-checkbox w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300"
                                       @change="selectedCount = document.querySelectorAll('input[type=checkbox][name=\'bank_question_ids[]\']:checked').length">
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-xs font-bold uppercase">{{ str_replace('_', ' ', $question->type) }}</span>
                                    <span class="text-xs text-slate-400 font-bold">{{ $question->score }} Poin</span>
                                </div>
                                <div class="prose prose-sm text-slate-600 line-clamp-2 select-none group-hover:text-slate-900">
                                    {!! strip_tags($question->content) !!}
                                </div>
                            </div>
                        </label>
                        @endforeach
                        @else
                        <p class="text-center text-slate-400 py-4 italic">Tidak ada soal di bank ini.</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Sticky Footer for Action -->
            <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 shadow-lg md:pl-72 z-20">
                <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <div>
                            <span class="text-slate-500 font-medium block text-xs uppercase tracking-wider mb-1">Total Terpilih</span>
                            <strong class="text-blue-600 text-2xl" x-text="selectedCount">0</strong> <span class="text-slate-400">soal</span>
                        </div>
                        <div class="h-10 w-px bg-slate-200"></div>
                        <div class="flex items-center gap-4">
                            <span class="text-slate-500 font-medium text-sm">Mode Import:</span>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="import_mode" value="add" checked class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                <span class="text-slate-700 text-sm font-medium">Tambah (Append)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="import_mode" value="replace" class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <span class="text-red-700 text-sm font-medium">Ganti Semua (Reset)</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit" :disabled="selectedCount === 0" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed w-full md:w-auto">
                        <i class="fa-solid fa-cloud-arrow-down mr-2"></i> Import Soal
                    </button>
                </div>
            </div>

        </form>
    @else
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-2xl">
                <i class="fa-solid fa-database"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-700 mb-2">Belum ada Bank Soal</h3>
            <p class="text-slate-500 mb-6">Buat bank soal terlebih dahulu di menu Bank Soal.</p>
            <a href="{{ route('admin.question-banks.create') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i> Buat Bank Soal
            </a>
        </div>
    @endif
@endsection
