@extends('layouts.app')

@section('title', 'Hasil Ujian')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.exams.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Hasil Ujian: {{ $exam->title }}</h2>
                <p class="text-slate-500">Daftar nilai peserta dan koreksi jawaban</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
        
        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3 border border-green-100">
                <i class="fa-solid fa-check-circle text-xl"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="p-4 w-16">Rank</th>
                        <th class="p-4">Peserta</th>
                        <th class="p-4">Waktu Mulai</th>
                        <th class="p-4">Waktu Selesai</th>
                        <th class="p-4">Durasi</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Nilai Total</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse($attempts as $attempt)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-bold text-slate-500 text-center">
                            #{{ $loop->iteration }}
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-slate-800">{{ $attempt->user->name }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $attempt->user->username }}</div>
                        </td>
                        <td class="p-4 text-slate-600">
                            {{ $attempt->start_time->format('d M Y, H:i') }}
                        </td>
                        <td class="p-4 text-slate-600">
                            {{ $attempt->end_time ? $attempt->end_time->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="p-4 text-slate-600 font-mono text-xs">
                            @if($attempt->end_time && $attempt->start_time)
                                {{ $attempt->start_time->diff($attempt->end_time)->format('%Hj %Im %Sd') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-4">
                            @if($attempt->end_time)
                                <span class="px-2 py-1 rounded bg-green-100 text-green-700 font-bold text-xs">Selesai</span>
                            @else
                                <span class="px-2 py-1 rounded bg-orange-100 text-orange-700 font-bold text-xs animate-pulse">Sedang Mengerjakan</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            @if($attempt->score !== null)
                                <span class="text-lg font-bold text-blue-600">{{ number_format($attempt->score, 1) }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.exams.results.show', ['exam' => $exam->id, 'attempt' => $attempt->id]) }}" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition shadow-sm text-xs font-bold">
                                <i class="fa-solid fa-pen-to-square"></i> Koreksi / Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">
                            <i class="fa-solid fa-clipboard-list text-3xl mb-2 opacity-20"></i>
                            <p>Belum ada peserta yang mengerjakan ujian ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
