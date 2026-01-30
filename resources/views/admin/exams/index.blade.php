@extends('layouts.app')

@section('title', 'Manajemen Ujian')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Ujian</h2>
            <p class="text-slate-500">Kelola daftar ujian, soal, dan jadwal</p>
        </div>
        <a href="{{ route('admin.exams.create') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Buat Ujian Baru
        </a>
    </div>

    <!-- Tab Navigation -->
    <div class="mb-6 border-b border-slate-200">
        <div class="flex gap-6 relative">
            <button onclick="switchTab('active')" id="tab-btn-active" class="pb-3 text-sm font-bold border-b-2 border-blue-600 text-blue-600 transition-colors">
                Sedang Berjalan / Akan Datang
                <span class="ml-2 bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full text-xs">{{ $activeExams->count() }}</span>
            </button>
            <button onclick="switchTab('expired')" id="tab-btn-expired" class="pb-3 text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors">
                Selesai / Kedaluwarsa
                <span class="ml-2 bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full text-xs">{{ $expiredExams->count() }}</span>
            </button>
        </div>
    </div>

    <!-- Active Exams Tab -->
    <div id="tab-content-active" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
        @forelse($activeExams as $exam)
            @include('admin.exams._card', ['exam' => $exam, 'status' => 'active'])
        @empty
            <div class="col-span-full text-center py-12 text-slate-400">
                <i class="fa-solid fa-calendar-xmark text-4xl mb-3"></i>
                <p>Tidak ada ujian aktif saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Expired Exams Tab -->
    <div id="tab-content-expired" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
        @forelse($expiredExams as $exam)
            @include('admin.exams._card', ['exam' => $exam, 'status' => 'expired'])
        @empty
            <div class="col-span-full text-center py-12 text-slate-400">
                <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                <p>Belum ada ujian yang selesai.</p>
            </div>
        @endforelse
    </div>

    <!-- JS for Tabs -->
    <script>
        function switchTab(tab) {
            // Hide all
            document.getElementById('tab-content-active').classList.add('hidden');
            document.getElementById('tab-content-expired').classList.add('hidden');
            
            // Reset buttons
            document.getElementById('tab-btn-active').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('tab-btn-active').classList.add('border-transparent', 'text-slate-500');
            
            document.getElementById('tab-btn-expired').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('tab-btn-expired').classList.add('border-transparent', 'text-slate-500');

            // Show selected
            document.getElementById('tab-content-' + tab).classList.remove('hidden');
            document.getElementById('tab-btn-' + tab).classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('tab-btn-' + tab).classList.remove('border-transparent', 'text-slate-500');
        }
    </script>
@endsection

@push('scripts')
<script>
    function confirmDelete(examId) {
        Swal.fire({
            title: 'Hapus Ujian?',
            text: "Semua data terkait (soal, nilai siswa) akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl',
                cancelButton: 'rounded-xl'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + examId).submit();
            }
        })
    }
</script>
@endpush
