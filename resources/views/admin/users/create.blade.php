@extends('layouts.app')

@section('title', 'Tambah Peserta')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="text-slate-500 hover:text-blue-600 transition font-medium flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Peserta
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-8">
            <div class="mb-8 border-b border-slate-100 pb-6">
                <h2 class="text-xl font-bold text-slate-800">Tambah Peserta Baru</h2>
                <p class="text-slate-500 mt-1">Buat akun untuk siswa agar dapat mengikuti ujian.</p>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: budi123"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium font-mono">
                        <p class="text-xs text-slate-400 mt-1">Digunakan untuk login siswa.</p>
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Asal / Instansi</label>
                        <input type="text" name="origin" value="{{ old('origin') }}" placeholder="Contoh: SMA Negeri 1 Jakarta"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                        <p class="text-xs text-slate-400 mt-1">Opsional: Asal sekolah atau instansi peserta.</p>
                        @error('origin')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                        <input type="text" name="password" required placeholder="Masukkan password..."
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium font-mono">
                        <p class="text-xs text-slate-400 mt-1">Password akan dienkripsi dengan MD5.</p>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 mt-8 border-t border-slate-100 flex justify-end gap-3">
                    <a href="{{ route('admin.users.index') }}" class="px-6 py-3 rounded-xl font-bold text-slate-500 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" class="px-6 py-3 rounded-xl font-bold bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                        Simpan Peserta
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
