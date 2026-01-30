@extends('layouts.app')

@section('title', 'Edit Ujian')

@section('content')
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Ujian</h2>
            <p class="text-slate-500">Perbarui detail ujian</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 max-w-3xl">
        <form action="{{ route('admin.exams.update', $exam->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul Ujian</label>
                    <input type="text" name="title" value="{{ old('title', $exam->title) }}" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium resize-none">{{ old('description', $exam->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-6 mt-2">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-alt text-blue-600"></i> Pengaturan Waktu
                    </h3>
                    
                    <div class="mb-6">
                        @php
                            $defaultMode = 'flexible';
                            if($exam->start_time && $exam->end_time) {
                                $window = $exam->end_time->diffInMinutes($exam->start_time);
                                // If duration is close to window (within 5 mins), it's Fixed
                                if(abs($window - $exam->duration_minutes) < 5) {
                                    $defaultMode = 'fixed';
                                }
                            }
                        @endphp
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tipe Jadwal</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="timing_mode" value="flexible" class="peer sr-only" {{ old('timing_mode', $defaultMode) == 'flexible' ? 'checked' : '' }} onchange="toggleTimingMode()">
                                <div class="p-4 border-2 border-slate-200 rounded-xl hover:border-blue-400 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all">
                                    <div class="font-bold text-slate-700 peer-checked:text-blue-700"><i class="fa-solid fa-hourglass-start mr-2"></i> Durasi (Fleksibel)</div>
                                    <p class="text-xs text-slate-500 mt-1">Siswa punya durasi tertentu (misal 60 menit) dalam rentang waktu yang tersedia.</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="timing_mode" value="fixed" class="peer sr-only" {{ old('timing_mode', $defaultMode) == 'fixed' ? 'checked' : '' }} onchange="toggleTimingMode()">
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
                            <input type="text" name="start_time" id="start_time" value="{{ old('start_time', $exam->start_time ? $exam->start_time->format('Y-m-d H:i') : '') }}" required placeholder="Pilih waktu mulai..."
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                            @error('start_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Waktu Selesai</label>
                            <input type="text" name="end_time" id="end_time" value="{{ old('end_time', $exam->end_time ? $exam->end_time->format('Y-m-d H:i') : '') }}" required placeholder="Pilih waktu selesai..."
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-medium">
                            @error('end_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div id="durationContainer" class="mt-6 transition-all duration-300">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Durasi Pengerjaan (Menit)</label>
                        <div class="relative">
                            <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" 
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

                <div class="border-t border-slate-100 pt-6 mt-6">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-star text-blue-600"></i> Bobot Nilai (Default)
                    </h3>
                    <p class="text-xs text-slate-500 mb-4">Bobot nilai ini akan digunakan secara otomatis saat Anda menambahkan soal baru.</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilihan Ganda</label>
                            <input type="number" name="grading_weights[multiple_choice]" value="{{ $exam->grading_weights['multiple_choice'] ?? 5 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilihan Ganda Kompleks</label>
                            <input type="number" name="grading_weights[complex_multiple_choice]" value="{{ $exam->grading_weights['complex_multiple_choice'] ?? 5 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Benar / Salah</label>
                            <input type="number" name="grading_weights[true_false]" value="{{ $exam->grading_weights['true_false'] ?? 1 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Menjodohkan</label>
                            <input type="number" name="grading_weights[matching]" value="{{ $exam->grading_weights['matching'] ?? 5 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Pendek</label>
                            <input type="number" name="grading_weights[short_essay]" value="{{ $exam->grading_weights['short_essay'] ?? 5 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Panjang</label>
                            <input type="number" name="grading_weights[essay]" value="{{ $exam->grading_weights['essay'] ?? 10 }}" 
                                class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-blue-500 outline-none transition-all font-medium text-center">
                        </div>
                    </div>

                <div class="mb-6 mt-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pengaturan Tambahan</label>
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-6">
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-slate-600">Status:</span>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="is_active" value="1" class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300" {{ old('is_active', $exam->is_active) ? 'checked' : '' }}>
                                    <span class="text-slate-700 font-medium">Aktif</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="is_active" value="0" class="w-5 h-5 text-slate-400 focus:ring-slate-400 border-gray-300" {{ !old('is_active', $exam->is_active) ? 'checked' : '' }}>
                                    <span class="text-slate-500">Draft</span>
                                </label>
                            </div>

                            <div class="h-6 w-px bg-slate-200 hidden md:block"></div>

                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="randomize_questions" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300" {{ old('randomize_questions', $exam->randomize_questions) ? 'checked' : '' }}>
                                <span class="text-slate-700 font-medium">Acak Urutan Soal</span>
                            </label>
                        </div>

                        <div class="flex flex-wrap items-center gap-6 pt-4 border-t border-slate-100">
                            <label class="flex items-center gap-2 cursor-pointer select-none" title="Siswa dapat melihat nilai akhir setelah selesai">
                                <input type="checkbox" name="show_score" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300" {{ old('show_score', $exam->show_score) ? 'checked' : '' }}>
                                <span class="text-slate-700 font-medium">Tampilkan Nilai ke Peserta</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer select-none" title="Siswa dapat melihat ranking mereka di antara peserta lain">
                                <input type="checkbox" name="show_rank" value="1" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300" {{ old('show_rank', $exam->show_rank) ? 'checked' : '' }}>
                                <span class="text-slate-700 font-medium">Tampilkan Ranking ke Peserta</span>
                            </label>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Init Flatpickr
                        const startPicker = flatpickr("#start_time", {
                            enableTime: true,
                            dateFormat: "Y-m-d H:i",
                            time_24hr: true,
                            onChange: function(selectedDates, dateStr, instance) {
                                endPicker.set('minDate', dateStr);
                                autoCalcDuration();
                            }
                        });

                        const endPicker = flatpickr("#end_time", {
                            enableTime: true,
                            dateFormat: "Y-m-d H:i",
                            minDate: document.getElementById('start_time').value || "today",
                            time_24hr: true,
                            onChange: function(selectedDates, dateStr, instance) {
                                autoCalcDuration();
                            }
                        });
                        
                        // Initial Toggle
                        toggleTimingMode();
                    });

                    function toggleTimingMode() {
                        const mode = document.querySelector('input[name="timing_mode"]:checked').value;
                        const durationContainer = document.getElementById('durationContainer');
                        const durationInput = document.getElementById('duration_minutes');
                        
                        if (mode === 'fixed') {
                            durationContainer.classList.add('opacity-50', 'pointer-events-none');
                            if(durationContainer.classList.contains('hidden')) durationContainer.classList.remove('hidden');
                            
                            durationInput.removeAttribute('required');
                            durationInput.setAttribute('readonly', 'readonly');
                            autoCalcDuration();
                        } else {
                            durationContainer.classList.remove('opacity-50', 'pointer-events-none', 'hidden');
                            durationInput.setAttribute('required', 'required');
                            durationInput.removeAttribute('readonly');
                        }
                    }

                    function autoCalcDuration() {
                        const mode = document.querySelector('input[name="timing_mode"]:checked').value;
                        if(mode !== 'fixed') return;

                        const startStr = document.getElementById('start_time').value;
                        const endStr = document.getElementById('end_time').value;
                        
                        if(startStr && endStr) {
                            const start = new Date(startStr);
                            const end = new Date(endStr);
                            const diffMins = Math.floor((end - start) / 60000);
                            
                            if(diffMins > 0) {
                                document.getElementById('duration_minutes').value = diffMins;
                            } else {
                                document.getElementById('duration_minutes').value = '';
                            }
                        }
                    }
                </script>

                <div class="pt-6 border-t border-slate-100 flex justify-end gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fa-solid fa-save"></i> Perbarui Ujian
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
