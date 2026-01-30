@extends('layouts.app')

@section('title', 'Riwayat Ujian')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Ujian</h2>
        <p class="text-slate-500">Daftar ujian yang telah Anda selesaikan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($exams as $exam)
        @php
            $attempt = $exam->attempts->first();
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col h-full group">
            <div class="h-32 bg-slate-100 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 pattern-grid-lg"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-slate-800 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-xl font-bold leading-tight mb-1">{{ $exam->title }}</h3>
                    <p class="text-slate-500 text-sm line-clamp-1 opacity-90">{{ $exam->description }}</p>
                </div>
                <div class="absolute top-4 right-4 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200 flex items-center gap-1">
                    <i class="fa-solid fa-check-circle"></i> Selesai
                </div>
            </div>
            
            <div class="p-6 flex-1 flex flex-col">
                <!-- Meta Info -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Tanggal Selesai</p>
                            <p class="font-bold text-slate-700">{{ $attempt->end_time->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    @if($exam->show_score)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Nilai Akhir</p>
                            <p class="font-bold text-slate-700">{{ number_format($attempt->score, 1) }}</p>
                        </div>
                    </div>
                    @else
                    <div class="flex items-center gap-3 opacity-50">
                        <div class="w-10 h-10 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Nilai Akhir</p>
                            <p class="font-bold text-slate-500 text-xs italic">Disembunyikan</p>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="mt-auto">
                    <a href="{{ route('student.exam.show', $exam->id) }}" class="w-full text-center py-3.5 font-bold rounded-xl shadow-sm border border-slate-200 text-slate-600 hover:bg-slate-50 transition flex items-center justify-center gap-2">
                        Lihat Detail <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach

        @if($exams->isEmpty())
        <div class="col-span-full text-center py-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 text-slate-400 rounded-full mb-4">
                <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-700">Belum ada riwayat</h3>
            <p class="text-slate-500">Anda belum menyelesaikan ujian apapun.</p>
        </div>
        @endif
    </div>
@endsection
