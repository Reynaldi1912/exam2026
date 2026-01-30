@extends('layouts.app')

@section('title', 'Buat Bank Soal')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.question-banks.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Buat Bank Soal Baru</h2>
                <p class="text-slate-500">Isi detail di bawah ini untuk membuat bank soal.</p>
            </div>
        </div>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('admin.question-banks.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Judul Bank Soal <span class="text-red-500">*</span></label>
                <input type="text" name="title" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition"
                       placeholder="Contoh: Bank Soal Matematika Dasar">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" rows="4" 
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition"
                          placeholder="Deskripsi singkat mengenai isi bank soal ini..."></textarea>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                    <i class="fa-solid fa-save mr-2"></i> Simpan Bank Soal
                </button>
                <a href="{{ route('admin.question-banks.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
