@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Dashboard Overview</h2>
        <p class="text-slate-500">Selamat datang kembali, {{ Auth::user()->name }}</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase">Total Ujian</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $totalExams }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase">Total Siswa</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $totalStudents }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-500 uppercase">Ujian Aktif</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $activeExamsCount }}</h3>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="font-bold text-lg text-slate-800 mb-4">Akses Cepat</h3>
        <div class="flex gap-4">
            <a href="{{ route('admin.exams.create') }}" class="px-5 py-3 bg-blue-50 text-blue-700 font-bold rounded-xl hover:bg-blue-100 transition flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i> Buat Ujian Baru
            </a>
            <a href="{{ route('admin.exams.index') }}" class="px-5 py-3 bg-slate-50 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition flex items-center gap-2">
                <i class="fa-solid fa-list-check"></i> Kelola Ujian
            </a>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-3 bg-slate-50 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition flex items-center gap-2">
                <i class="fa-solid fa-users-gear"></i> Kelola Siswa
            </a>
        </div>
    </div>
@endsection
