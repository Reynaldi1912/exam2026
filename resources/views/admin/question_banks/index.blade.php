@extends('layouts.app')

@section('title', 'Bank Soal')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Bank Soal</h2>
            <p class="text-slate-500">Kelola kumpulan soal untuk digunakan pada ujian.</p>
        </div>
        
        <a href="{{ route('admin.question-banks.create') }}" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Buat Bank Soal
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3 border border-green-100">
            <i class="fa-solid fa-check-circle text-xl"></i>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($banks as $bank)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden group flex flex-col h-full">
                <div class="p-6 flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                            <i class="fa-solid fa-database text-xl"></i>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="text-slate-400 hover:text-slate-600 p-2">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <div x-show="open" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 z-10 py-1" style="display: none;">
                                <form action="{{ route('admin.question-banks.destroy', $bank->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bank soal ini? Semua soal di dalamnya akan ikut terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                        <i class="fa-regular fa-trash-can w-4"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition">{{ $bank->title }}</h3>
                    <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ $bank->description ?? 'Tidak ada deskripsi' }}</p>
                    
                    <div class="flex items-center gap-4 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <span>{{ $bank->questions_count }} Soal</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span>{{ $bank->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                
                <div class="bg-slate-50 p-4 border-t border-slate-100 mt-auto">
                    <a href="{{ route('admin.question-banks.show', $bank->id) }}" class="block w-full text-center py-2 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 hover:border-slate-300 transition">
                        Kelola Soal
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-slate-400 bg-white rounded-2xl border border-slate-200 border-dashed">
                <i class="fa-solid fa-folder-open text-4xl mb-3 opacity-50"></i>
                <p>Belum ada bank soal. Silakan buat baru.</p>
            </div>
        @endforelse
    </div>
@endsection
