@extends('layouts.app')

@section('title', 'Buat Ujian Baru')

@section('content')
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Buat Ujian Baru</h2>
            <p class="text-slate-500">Isi detail ujian di bawah ini</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 max-w-3xl">
        <form action="{{ route('admin.exams.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul Ujian</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium" 
                        placeholder="Contoh: Ujian Akhir Semester Matematika">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium resize-none" 
                        placeholder="Deskripsi singkat tentang ujian ini...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-6 mt-2">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-alt text-blue-600"></i> Pengaturan Waktu
                    </h3>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tipe Jadwal</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="timing_mode" value="flexible" class="peer sr-only" checked onchange="toggleTimingMode()">
                                <div class="p-4 border-2 border-slate-200 rounded-xl hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all">
                                    <div class="font-bold text-slate-700 peer-checked:text-blue-700"><i class="fa-solid fa-hourglass-start mr-2"></i> Durasi (Fleksibel)</div>
                                    <p class="text-xs text-slate-500 mt-1">Siswa punya durasi tertentu (misal 60 menit) dalam rentang waktu yang tersedia.</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="timing_mode" value="fixed" class="peer sr-only" onchange="toggleTimingMode()">
                                <div class="p-4 border-2 border-slate-200 rounded-xl hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all">
                                    <div class="font-bold text-slate-700 peer-checked:text-blue-700"><i class="fa-solid fa-calendar-check mr-2"></i> Jadwal Pasti (Setting Waktu)</div>
                                    <p class="text-xs text-slate-500 mt-1">Ujian dimulai dan diakhiri serentak sesuai tanggal mulai dan selesai.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Waktu Mulai</label>
                            <input type="datetime-local" name="start_time" id="start_time" value="{{ old('start_time') }}" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                            @error('start_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Waktu Selesai</label>
                            <input type="datetime-local" name="end_time" id="end_time" value="{{ old('end_time') }}" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                            @error('end_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div id="durationContainer" class="mt-6 transition-all duration-300">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Durasi Pengerjaan (Menit)</label>
                        <div class="relative">
                            <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', 60) }}" 
                                class="w-full pl-4 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium text-lg">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400 font-bold text-xs">
                                MENIT
                            </div>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Berapa lama siswa bisa mengerjakan soal.</p>
                        @error('duration_minutes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <script>
                    function toggleTimingMode() {
                        const mode = document.querySelector('input[name="timing_mode"]:checked').value;
                        const durationContainer = document.getElementById('durationContainer');
                        const durationInput = document.getElementById('duration_minutes');
                        
                        if (mode === 'fixed') {
                            durationContainer.classList.add('opacity-50', 'pointer-events-none', 'hidden');
                            durationInput.removeAttribute('required');
                        } else {
                            durationContainer.classList.remove('opacity-50', 'pointer-events-none', 'hidden');
                            durationInput.setAttribute('required', 'required');
                        }
                    }
                    // Init
                    document.addEventListener('DOMContentLoaded', toggleTimingMode);
                </script>

                <div class="mb-6 mt-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pengaturan Tambahan</label>
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-6">
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-slate-600">Status:</span>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="is_active" value="1" class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300" checked>
                                    <span class="text-slate-700 font-medium">Aktif</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="is_active" value="0" class="w-5 h-5 text-slate-400 focus:ring-slate-400 border-gray-300">
                                    <span class="text-slate-500">Draft</span>
                                </label>
                            </div>

                            <div class="h-6 w-px bg-slate-200 hidden md:block"></div>

                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="randomize_questions" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                                <span class="text-slate-700 font-medium">Acak Urutan Soal</span>
                            </label>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-6 pt-4 border-t border-slate-100">
                            <label class="flex items-center gap-2 cursor-pointer select-none" title="Siswa dapat melihat nilai akhir setelah selesai">
                                <input type="checkbox" name="show_score" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300" checked>
                                <span class="text-slate-700 font-medium">Tampilkan Nilai ke Peserta</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer select-none" title="Siswa dapat melihat ranking mereka di antara peserta lain">
                                <input type="checkbox" name="show_rank" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                                <span class="text-slate-700 font-medium">Tampilkan Ranking ke Peserta</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-4 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.exams.index') }}" class="px-6 py-3 font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fa-solid fa-save"></i> Simpan Ujian
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
