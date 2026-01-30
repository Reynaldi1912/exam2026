<div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col h-full relative group">
    @if($status === 'expired')
        <div class="absolute top-0 right-0 bg-slate-100 text-slate-500 px-3 py-1 text-[10px] font-bold uppercase rounded-bl-xl z-10">Selesai</div>
    @endif

    <div class="p-6 flex-1">
        <div class="flex justify-between items-start mb-4">
            <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                {{ $exam->duration_minutes }} Menit
            </span>
            @if($status === 'active')
                <span class="{{ $exam->is_active ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    {{ $exam->is_active ? 'Aktif' : 'Draft' }}
                </span>
            @endif
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $exam->title }}</h3>
        <p class="text-slate-500 text-sm line-clamp-2">{{ $exam->description }}</p>
        
        <div class="mt-4 space-y-2">
            @if($exam->start_time && $exam->end_time)
                @php
                    $now = \Carbon\Carbon::now();
                    $start = $exam->start_time;
                    $end = $exam->end_time;
                    $windowDuration = $end->diffInMinutes($start);
                    $isStrict = abs($windowDuration - $exam->duration_minutes) < 5; 
                @endphp
                <div class="text-xs text-slate-500 bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <div class="flex items-center gap-2 mb-2">
                        @if($isStrict)
                            <i class="fa-regular fa-calendar-check text-blue-500"></i>
                            <span class="font-bold text-slate-700">Terjadwal</span>
                        @else
                            <i class="fa-solid fa-business-time text-orange-500"></i>
                            <span class="font-bold text-slate-700">Fleksibel</span>
                        @endif

                        <!-- Countdown Logic -->
                        @if($status === 'active')
                            <span class="ml-auto font-extrabold px-2 py-0.5 rounded text-[10px] {{ $now->lt($start) ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600' }}">
                                @if($now->lt($start))
                                    Mulai dlm {{ $start->diffForHumans($now, true) }}
                                @else
                                    Sisa {{ $end->diffForHumans($now, true) }}
                                @endif
                            </span>
                        @endif
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-[10px]">
                        <div>
                            <span class="block uppercase text-slate-400 font-bold">Mulai</span>
                            <span class="font-medium text-slate-700">{{ $exam->start_time->format('d M H:i') }}</span>
                        </div>
                        <div>
                            <span class="block uppercase text-slate-400 font-bold">Selesai</span>
                            <span class="font-medium text-slate-700">{{ $exam->end_time->format('d M H:i') }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-xs text-slate-500 bg-slate-50 p-2 rounded-lg border border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-hourglass-start text-orange-500"></i>
                    <span class="font-bold text-slate-700">Fleksibel (Kapan Saja)</span>
                </div>
            @endif

            <div class="flex items-center gap-4 text-sm text-slate-400 pt-2 border-t border-slate-50">
                <span><i class="fa-solid fa-list-ol mr-1"></i> {{ $exam->questions_count }} Soal</span>
                <span><i class="fa-solid fa-users mr-1"></i> {{ $exam->attempts_count ?? 0 }} Peserta</span>
            </div>
        </div>
    </div>
    
    <div class="bg-slate-50 p-4 border-t border-slate-100 grid grid-cols-5 gap-2">
        <a href="{{ route('admin.exams.edit', $exam->id) }}" class="text-center py-2 bg-white border border-slate-200 rounded-lg text-slate-600 font-bold text-sm hover:bg-slate-50 transition" title="Edit Ujian">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        <a href="{{ route('admin.exams.questions.index', $exam->id) }}" class="text-center py-2 bg-white border border-slate-200 rounded-lg text-slate-600 font-bold text-sm hover:bg-slate-50 transition" title="Kelola Soal">
            <i class="fa-solid fa-clipboard-list"></i>
        </a>
        <a href="{{ route('admin.exams.participants', $exam->id) }}" class="text-center py-2 bg-white border border-slate-200 rounded-lg text-purple-600 font-bold text-sm hover:bg-slate-50 transition" title="Kelola Peserta">
            <i class="fa-solid fa-users"></i>
        </a>
        <a href="{{ route('admin.exams.results.index', $exam->id) }}" class="text-center py-2 bg-white border border-slate-200 rounded-lg text-emerald-600 font-bold text-sm hover:bg-slate-50 transition" title="Hasil & Nilai">
            <i class="fa-solid fa-square-poll-vertical"></i>
        </a>
        <button onclick="confirmDelete('{{ $exam->id }}')" class="w-full text-center py-2 bg-white border border-red-200 rounded-lg text-red-500 font-bold text-sm hover:bg-red-50 transition" title="Hapus Ujian">
            <i class="fa-solid fa-trash"></i>
        </button>
        <form id="delete-form-{{ $exam->id }}" action="{{ route('admin.exams.destroy', $exam->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
