@extends('layouts.app')

@section('title', 'Kelola Peserta Ujian')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Peserta Ujian: {{ $exam->title }}</h2>
                <p class="text-slate-500">Pilih siswa yang berhak mengikuti ujian ini</p>
            </div>
        </div>
        
        <button type="submit" form="participantForm" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fa-solid fa-save"></i> Simpan Perubahan
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
        
        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3 border border-green-100">
                <i class="fa-solid fa-check-circle text-xl"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex items-center justify-between mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <div class="flex items-center gap-2">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="selectAll" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                    <span class="text-slate-700 font-bold">Pilih Semua Siswa</span>
                </label>
            </div>
            <div class="text-sm text-slate-500">
                <span class="font-bold text-slate-800" id="selectedCount">0</span> siswa terpilih
            </div>
        </div>

        <form id="participantForm" action="{{ route('admin.exams.participants.store', $exam->id) }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($students as $student)
                @php
                    $attempt = $student->attempts->first();
                    $status = 'belum';
                    $statusClass = 'bg-slate-100 text-slate-500';
                    $statusText = 'Belum Mengerjakan';
                    
                    if($attempt) {
                        if($attempt->end_time) {
                            $status = 'selesai';
                            $statusClass = 'bg-green-100 text-green-700';
                            $statusText = 'Selesai';
                        } else {
                            $status = 'proses';
                            $statusClass = 'bg-orange-100 text-orange-700 animate-pulse';
                            $statusText = 'Sedang Mengerjakan';
                        }
                    }
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 hover:border-blue-300 transition group p-4 flex flex-col justify-between">
                    <!-- Selection Area -->
                    <label class="flex items-start gap-4 cursor-pointer mb-3">
                        <div class="flex-shrink-0 pt-1">
                            <input type="checkbox" name="participants[]" value="{{ $student->id }}" 
                                class="participant-checkbox w-5 h-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300"
                                {{ in_array($student->id, $assignedIds) ? 'checked' : '' }}>
                        </div>
                        <div>
                            <div class="font-bold text-slate-700 group-hover:text-blue-700 transition">{{ $student->name }}</div>
                            <div class="text-xs text-slate-500 font-mono mt-0.5">{{ $student->username }}</div>
                        </div>
                    </label>

                    <!-- Status & Actions -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-bold px-2 py-1 rounded-md {{ $statusClass }}">
                            {{ $statusText }}
                        </span>

                        @if($attempt)
                        <button type="button" onclick="confirmReset('{{ $student->id }}', '{{ $student->name }}')" class="text-xs text-red-500 hover:text-red-700 font-bold hover:underline">
                            <i class="fa-solid fa-rotate-left mr-1"></i> Reset
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12 text-slate-400">
                    <i class="fa-solid fa-users-slash text-4xl mb-3 opacity-20"></i>
                    <p>Belum ada data siswa. Silakan tambah siswa terlebih dahulu.</p>
                </div>
                @endforelse
            </div>
        </form>

        <!-- Hidden Reset Form -->
        <form id="resetForm" method="POST">
            @csrf
        </form>

        <script>
            function confirmReset(userId, userName) {
                if(confirm('Apakah Anda yakin ingin mereset ujian siswa "' + userName + '"? \n\nSiswa harus mengerjakan ulang dari awal.')) {
                    const form = document.getElementById('resetForm');
                    form.action = "{{ route('admin.exams.participants.reset', ['exam' => $exam->id, 'user' => ':userId']) }}".replace(':userId', userId);
                    form.submit();
                }
            }
        </script>
    </div>

    <script>
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.participant-checkbox');
        const countSpan = document.getElementById('selectedCount');

        function updateCount() {
            const checked = document.querySelectorAll('.participant-checkbox:checked').length;
            countSpan.textContent = checked;
        }

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateCount();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateCount);
        });

        updateCount();
    </script>
@endsection
