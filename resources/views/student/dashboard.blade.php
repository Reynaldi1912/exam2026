@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Ujian Tersedia</h2>
        <p class="text-slate-500">Silakan pilih ujian yang ingin Anda kerjakan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($exams as $exam)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col h-full group">
            <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-600 relative overflow-hidden">
                <div class="absolute inset-0 opacity-20 pattern-grid-lg"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                    <h3 class="text-xl font-bold leading-tight mb-1">{{ $exam->title }}</h3>
                    <p class="text-blue-100 text-sm line-clamp-1 opacity-90">{{ $exam->description }}</p>
                </div>
            </div>
            
            <div class="p-6 flex-1 flex flex-col">
                <!-- Meta Info -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Durasi</p>
                            <p class="font-bold text-slate-700">{{ $exam->duration_minutes }} Menit</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400">Jumlah Soal</p>
                            <p class="font-bold text-slate-700">{{ $exam->questions_count ?? $exam->questions()->count() }} Soal</p>
                        </div>
                    </div>
                </div>

                <!-- Schedule Info -->
                <div class="mb-6 bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-[10px] uppercase font-bold text-slate-400 mb-2">Jadwal Ujian</p>
                    @if($exam->start_time && $exam->end_time)
                        <div class="space-y-2">
                             <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500"><i class="fa-regular fa-calendar-plus mr-1 w-4"></i> Mulai</span>
                                <span class="font-medium text-slate-700">{{ $exam->start_time->format('d M Y, H:i') }}</span>
                             </div>
                             <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-500"><i class="fa-regular fa-calendar-minus mr-1 w-4"></i> Selesai</span>
                                <span class="font-medium text-slate-700">{{ $exam->end_time->format('d M Y, H:i') }}</span>
                             </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-orange-600 font-medium">
                            <i class="fa-solid fa-infinity"></i>
                            <span>Fleksibel (Kapan Saja)</span>
                        </div>
                    @endif
                </div>

                <div class="mt-auto">
                    @php
                        $userAttempt = $exam->attempts->first(); // Since we filtered by user_id in controller
                        $isAvailable = true;
                        $message = 'Mulai Ujian';
                        $btnClass = 'bg-blue-600 hover:bg-blue-700 text-white shadow-blue-200';
                        $icon = 'fa-arrow-right';
                        $route = route('student.exam.start', $exam->id);
                        
                        // Priority 1: Check Attempt Status
                        if ($userAttempt) {
                            if ($userAttempt->end_time) {
                                $isAvailable = false;
                                $message = 'Selesai';
                                $btnClass = 'bg-emerald-100 text-emerald-600 cursor-not-allowed border border-emerald-200';
                                $icon = 'fa-check';
                            } else {
                                $message = 'Lanjutkan';
                                $btnClass = 'bg-amber-500 hover:bg-amber-600 text-white shadow-amber-200 animate-pulse';
                                $icon = 'fa-play';
                                // Direct entry for continue
                                $route = route('student.exam.show', $exam->id); 
                            }
                        } 
                        // Priority 2: Check Schedule (only if not already attempting)
                        elseif($exam->start_time && now() < $exam->start_time) {
                            $isAvailable = false;
                            $message = 'Belum Dimulai';
                            $btnClass = 'bg-slate-100 text-slate-400 cursor-not-allowed';
                            $icon = 'fa-clock';
                        } elseif($exam->end_time && now() > $exam->end_time) {
                            $isAvailable = false;
                            $message = 'Sudah Berakhir';
                            $btnClass = 'bg-red-50 text-red-400 cursor-not-allowed';
                            $icon = 'fa-ban';
                        }
                    @endphp

                    @if($userAttempt && !$userAttempt->end_time)
                        <!-- Continue Button (Direct Link) -->
                        <a href="{{ $route }}" target="_blank" class="w-full text-center py-3.5 font-bold rounded-xl shadow-lg transition flex items-center justify-center gap-2 {{ $btnClass }}">
                            {{ $message }} <i class="fa-solid {{ $icon }}"></i>
                        </a>
                    @elseif($isAvailable)
                        <!-- Start Button (Form POST) -->
                        <form action="{{ $route }}" method="POST" target="_blank">
                            @csrf
                            <button type="submit" class="w-full text-center py-3.5 font-bold rounded-xl shadow-lg transition flex items-center justify-center gap-2 {{ $btnClass }}">
                                {{ $message }} <i class="fa-solid {{ $icon }}"></i>
                            </button>
                        </form>
                    @else
                        <!-- Disabled Button -->
                        <button disabled class="w-full text-center py-3.5 font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-2 {{ $btnClass }}">
                            {{ $message }} <i class="fa-solid {{ $icon }}"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach

        @if($exams->isEmpty())
        <div class="col-span-full text-center py-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 text-slate-400 rounded-full mb-4">
                <i class="fa-solid fa-mug-hot text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-700">Tidak ada ujian aktif</h3>
            <p class="text-slate-500">Saat ini belum ada ujian yang dapat Anda kerjakan.</p>
        </div>
        @endif
    </div>
@endsection
