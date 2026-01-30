@extends('layouts.app')

@section('title', 'Daftar Hasil Ujian')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Hasil Ujian</h2>
        <p class="text-slate-500">Pilih ujian untuk melihat rekap nilai dan melakukan koreksi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($exams as $exam)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden group">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                            {{ $exam->attempts_count }} Peserta
                        </span>
                        <span class="{{ $exam->is_active ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                            {{ $exam->is_active ? 'Aktif' : 'Draft' }}
                        </span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition">{{ $exam->title }}</h3>
                    <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ $exam->description }}</p>
                    
                    <div class="text-xs text-slate-400 flex items-center gap-4">
                        <span><i class="fa-regular fa-clock mr-1"></i> {{ $exam->duration_minutes }} Menit</span>
                        <span><i class="fa-solid fa-list-ol mr-1"></i> {{ $exam->questions_count }} Soal</span>
                    </div>
                </div>
                
                <div class="bg-slate-50 p-4 border-t border-slate-100">
                    <a href="{{ route('admin.exams.results.index', $exam->id) }}" class="block w-full text-center py-2 bg-blue-600 text-white rounded-xl font-bold text-sm shadow-blue-200 hover:bg-blue-700 transition">
                        <i class="fa-solid fa-chart-pie mr-2"></i> Lihat Hasil & Koreksi
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-slate-400">
                <i class="fa-solid fa-folder-open text-4xl mb-3 opacity-50"></i>
                <p>Belum ada ujian yang dibuat.</p>
            </div>
        @endforelse
    </div>
@endsection
