@extends('layouts.app')

@section('title', 'Hasil Ujian')

@section('content')
    <div class="max-w-3xl mx-auto py-12">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden text-center p-12">
            
            <div class="mb-6">
                <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-4xl mx-auto shadow-lg shadow-green-200 animate-bounce">
                    <i class="fa-solid fa-trophy"></i>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mb-2">Ujian Selesai!</h2>
            <p class="text-slate-500 mb-8">{{ $exam->title }}</p>

            <div class="grid grid-cols-1 {{ ($exam->show_score && $exam->show_rank) ? 'md:grid-cols-2' : '' }} gap-6 mb-12">
                @if($exam->show_score)
                <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100">
                    <div class="text-blue-600 text-sm font-bold uppercase tracking-wider mb-1">Nilai Akhir</div>
                    <div class="text-5xl font-extrabold text-blue-700">{{ number_format($attempt->score, 1) }}</div>
                </div>
                @endif
                
                @if($exam->show_rank)
                <div class="bg-purple-50 p-6 rounded-2xl border border-purple-100">
                    <div class="text-purple-600 text-sm font-bold uppercase tracking-wider mb-1">Peringkat Anda</div>
                    <div class="text-5xl font-extrabold text-purple-700">#{{ $rank }}</div>
                    <div class="text-xs text-purple-500 font-bold mt-2">Dari {{ $totalParticipants }} Peserta</div>
                </div>
                @endif

                @if(!$exam->show_score && !$exam->show_rank)
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 col-span-full">
                    <i class="fa-solid fa-clock-rotate-left text-4xl text-slate-300 mb-4"></i>
                    <p class="text-slate-500 font-medium">Terima kasih telah mengerjakan ujian.</p>
                    <p class="text-slate-400 text-sm">Nilai dan peringkat disembunyikan oleh admin.</p>
                </div>
                @endif
            </div>

            <div class="space-y-4">
                <a href="{{ route('student.dashboard') }}" class="inline-block px-8 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-700 transition shadow-lg">
                    <i class="fa-solid fa-house mr-2"></i> Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>
@endsection
