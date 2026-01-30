<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $exam->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; user-select: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; border: 2px solid #f1f5f9; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .question-container { display: none; }
        .question-container.active { display: block; animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); scale: 0.98; } to { opacity: 1; transform: translateY(0); scale: 1; } }
        
        /* Modern Radio/Checkbox Styling */
        input:checked + .selection-card { 
            border-color: #3b82f6; 
            background-color: #eff6ff; 
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.1), 0 2px 4px -1px rgba(59, 130, 246, 0.06);
        }
        input:checked + .selection-card .radio-indicator { 
            background-color: #3b82f6; 
            border-color: #3b82f6; 
            color: white; 
            transform: scale(1.1);
        }
        input:checked + .selection-card .checkbox-box { 
            background-color: #3b82f6; 
            border-color: #3b82f6; 
            color: white; 
        }
        input:checked + .selection-card .check-badge { opacity: 1; transform: scale(1); }
        
        .nav-item.active { background-color: #3b82f6; color: white; border-color: #3b82f6; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .nav-item.answered:not(.active) { background-color: #10b981; color: white; border-color: #10b981; }
    </style>
</head>
<body class="h-screen flex flex-col overflow-hidden text-slate-800" oncontextmenu="return false;">

    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 z-50 px-6 py-3 flex justify-between items-center h-20 shrink-0 sticky top-0">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl flex items-center justify-center font-bold shadow-lg shadow-blue-200 transform hover:scale-105 transition-transform duration-300">
                <i class="fa-solid fa-graduation-cap text-xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-slate-900 text-lg leading-tight">{{ $exam->title }}</h1>
                <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
                    <span><i class="fa-regular fa-clock mr-1"></i> {{ $exam->duration_minutes }} Menit</span>
                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                    <span>{{ $exam->questions->count() }} Soal</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button id="refreshBtn" class="bg-white border border-slate-200 text-slate-600 px-3 py-1.5 rounded-lg text-sm font-bold hover:bg-slate-50 transition active:scale-95 flex items-center gap-2" title="Refresh Halaman">
                <i class="fa-solid fa-rotate-right"></i>
                <span class="hidden md:inline">Refresh</span>
            </button>

            <div class="bg-white border border-slate-200 rounded-xl p-1.5 pr-4 flex items-center gap-3 shadow-sm">
                <div class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg font-bold text-sm tracking-wide uppercase">Sisa Waktu</div>
                <span id="timer" class="font-mono font-bold text-xl text-slate-800 tracking-tight">00:00:00</span>
            </div>
            
            <button id="toggleSidebar" class="md:hidden w-12 h-12 border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 hover:bg-slate-50 transition active:scale-95">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>
    </header>

    <main class="flex-1 flex overflow-hidden relative">
        <form id="examForm" action="{{ route('student.exam.submit', $exam->id) }}" method="POST" class="flex-1 flex overflow-hidden w-full relative">
            @csrf
            
            <!-- Question Area -->
            <section class="flex-1 overflow-y-auto p-4 md:p-8 w-full scroll-smooth" id="mainScroll">
                <div class="max-w-4xl mx-auto pb-32">
                    
                    <!-- Progress Bar (Mobile) -->
                    <div class="md:hidden mb-6 bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                        <div class="flex justify-between text-xs font-bold text-slate-500 mb-2">
                            <span>Progress Pengerjaan</span>
                            <span id="mobileProgressText">1/{{ $exam->questions->count() }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div id="mobileProgressBar" class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full rounded-full transition-all duration-500 ease-out shadow-[0_0_10px_rgba(59,130,246,0.5)]" style="width: 0%"></div>
                        </div>
                    </div>

                    @foreach($exam->questions as $index => $question)
                    <div class="question-container {{ $index === 0 ? 'active' : '' }}" data-id="{{ $index + 1 }}">
                        
                        <!-- Question Card -->
                        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden mb-8 transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)]">
                            <!-- Header -->
                            <div class="bg-slate-50/50 p-6 border-b border-slate-100 flex items-center justify-between">
                                <span class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow-lg shadow-blue-200">
                                    Soal No. {{ $index + 1 }}
                                </span>
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold uppercase tracking-wider">
                                    {{ str_replace('_', ' ', $question->type) }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="p-8">
                                <div class="text-xl md:text-2xl font-medium text-slate-800 leading-relaxed mb-8 prose prose-slate max-w-none">
                                    {!! $question->content !!}
                                </div>

                                <!-- Multimedia (Placeholder if needed in future) -->
                                {{-- @if($question->image) <img src="{{ asset($question->image) }}" class="rounded-xl mb-6 max-h-96 object-cover shadow-md"> @endif --}}

                                <!-- Options -->
                                @if($question->type === 'multiple_choice')
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($question->options as $option)
                                        @php
                                            $isChecked = isset($userAnswers[$question->id]) && $userAnswers[$question->id] == $option->id;
                                        @endphp
                                        <label class="cursor-pointer group block relative h-full">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="peer sr-only" {{ $isChecked ? 'checked' : '' }}>
                                            <div class="selection-card h-full flex items-center p-5 border-2 border-slate-100 rounded-2xl hover:border-blue-200 hover:bg-slate-50 transition-all duration-200 relative overflow-hidden">
                                                <div class="radio-indicator w-10 h-10 rounded-xl border-2 border-slate-200 bg-white flex items-center justify-center text-slate-400 font-bold mr-4 text-sm shadow-sm transition-all duration-300 group-hover:border-blue-300">
                                                    {{ chr(65 + $loop->index) }}
                                                </div>
                                                <div class="flex-1">
                                                    <span class="font-medium text-slate-700 text-lg group-hover:text-slate-900 leading-snug block">
                                                        {!! $option->content !!}
                                                    </span>
                                                </div>
                                                <i class="fa-solid fa-check-circle text-blue-600 absolute right-4 top-4 text-2xl check-badge opacity-0 transform scale-50 transition-all duration-300"></i>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>
                                
                                @elseif($question->type === 'complex_multiple_choice')
                                    <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-4 mb-6 flex gap-3 text-yellow-800">
                                        <i class="fa-solid fa-circle-exclamation text-xl mt-0.5"></i>
                                        <div>
                                            <p class="font-bold text-sm">Pilihan Ganda Kompleks</p>
                                            <p class="text-sm opacity-80">Anda dapat memilih lebih dari satu jawaban yang benar.</p>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        @foreach($question->options as $option)
                                        @php
                                            $isChecked = isset($userAnswers[$question->id]) && is_array($userAnswers[$question->id]) && in_array($option->id, $userAnswers[$question->id]);
                                        @endphp
                                        <label class="cursor-pointer select-none relative block">
                                            <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}" class="peer sr-only" {{ $isChecked ? 'checked' : '' }}>
                                            <div class="selection-card p-5 rounded-2xl border-2 border-slate-200 hover:border-blue-300 transition-all flex items-center shadow-sm">
                                                <div class="checkbox-box w-6 h-6 border-2 border-slate-300 rounded-lg mr-4 flex items-center justify-center text-transparent transition-colors bg-white">
                                                    <i class="fa-solid fa-check text-xs font-bold"></i>
                                                </div>
                                                <span class="font-medium text-slate-700 text-lg">{!! $option->content !!}</span>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>

                                @elseif($question->type === 'true_false')
                                    <div class="flex flex-col md:flex-row gap-4">
                                        @foreach($question->options as $option)
                                        @php
                                            $isChecked = isset($userAnswers[$question->id]) && $userAnswers[$question->id] == $option->id;
                                            $isTrue = strtolower($option->content) === 'benar';
                                        @endphp
                                        <label class="flex-1 cursor-pointer group relative">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="peer sr-only" {{ $isChecked ? 'checked' : '' }}>
                                            <div class="selection-card h-40 rounded-2xl border-2 border-slate-100 flex flex-col items-center justify-center gap-3 transition-all relative overflow-hidden {{ $isTrue ? 'hover:bg-green-50 hover:border-green-200' : 'hover:bg-red-50 hover:border-red-200' }}">
                                                <div class="w-14 h-14 rounded-full flex items-center justify-center {{ $isTrue ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} text-2xl shadow-inner">
                                                    <i class="fa-solid {{ $isTrue ? 'fa-check' : 'fa-xmark' }}"></i>
                                                </div>
                                                <span class="font-bold text-2xl {{ $isTrue ? 'text-green-700' : 'text-red-700' }}">{!! $option->content !!}</span>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>

                                @elseif($question->type === 'matching')
                                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-blue-800 text-sm mb-6 flex items-start gap-3">
                                        <i class="fa-solid fa-circle-info mt-1"></i>
                                        <div>
                                            <p class="font-bold">Panduan Menjodohkan:</p>
                                            <p>Pilih pasangan yang tepat dari kolom kanan untuk setiap pernyataan di kolom kiri.</p>
                                        </div>
                                    </div>
                                    
                                    @php
                                        // Get all matching pairs and shuffle them once per question
                                        $shuffledPairs = $question->options->filter(fn($o) => $o->matching_pair)->shuffle();
                                    @endphp
                                    
                                    <div class="space-y-4">
                                        @foreach($question->options as $option)
                                        @php
                                            $selectedVal = isset($userAnswers[$question->id]) && isset($userAnswers[$question->id][$option->id]) ? $userAnswers[$question->id][$option->id] : '';
                                        @endphp
                                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center gap-4">
                                            <!-- Left Content -->
                                            <div class="flex-1 font-medium text-slate-700">
                                                {!! $option->content !!}
                                            </div>
                                            
                                            <!-- Connector Icon -->
                                            <div class="hidden md:flex text-slate-300">
                                                <i class="fa-solid fa-arrow-right-long"></i>
                                            </div>

                                            <!-- Right Content (Selection) -->
                                            <div class="flex-1">
                                                <select name="answers[{{ $question->id }}][{{ $option->id }}]" class="w-full p-3 bg-slate-50 border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-slate-700 cursor-pointer">
                                                    <option value="" disabled {{ $selectedVal === '' ? 'selected' : '' }}>-- Pilih Pasangan --</option>
                                                    @foreach($shuffledPairs as $matchOption)
                                                        <option value="{{ $matchOption->matching_pair }}" {{ $selectedVal === $matchOption->matching_pair ? 'selected' : '' }}>{{ strip_tags($matchOption->matching_pair) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                @elseif($question->type === 'essay' || $question->type === 'short_essay')
                                    <div class="relative">
                                        <textarea name="answers[{{ $question->id }}]" data-question-id="{{ $question->id }}" class="essay-textarea w-full p-6 h-64 bg-slate-50 border-2 border-slate-200 rounded-2xl outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all font-medium text-slate-700 text-lg leading-relaxed placeholder-slate-400/70" placeholder="Ketik jawaban Anda secara lengkap di sini...">{{ $userAnswers[$question->id] ?? '' }}</textarea>
                                        <div class="flex items-center justify-between mt-3">
                                            <div class="text-xs text-slate-400 font-medium">
                                                <i class="fa-solid fa-keyboard mr-1"></i> Mode Esai - Klik tombol simpan setelah selesai menulis
                                            </div>
                                            <button type="button" onclick="saveEssay({{ $question->id }})" class="save-essay-btn px-4 py-2 bg-emerald-500 text-white text-sm font-bold rounded-lg hover:bg-emerald-600 transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                                                <i class="fa-solid fa-floppy-disk"></i>
                                                <span>Simpan Jawaban</span>
                                            </button>
                                        </div>
                                        <div id="essay-status-{{ $question->id }}" class="text-xs mt-2 hidden"></div>
                                    </div>
                                @endif
                            </div>
                            </div>
                        </div>

                        <!-- Info/Hint (Optional) -->
                        @if($index === $exam->questions->count() - 1)
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl flex gap-3 animate-pulse">
                            <i class="fa-solid fa-circle-info text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-bold text-blue-800 text-sm">Soal Terakhir!</h4>
                                <p class="text-sm text-blue-600">Pastikan Anda telah memeriksa semua jawaban sebelum menekan tombol selesai.</p>
                            </div>
                        </div>
                        @endif

                    </div>
                    @endforeach
                </div>
            </section>

            <!-- Sidebar -->
            <aside id="sidebar" class="fixed inset-y-0 right-0 w-80 bg-white/95 backdrop-blur-xl shadow-2xl transform translate-x-full md:translate-x-0 md:static md:shadow-none border-l border-slate-200 transition-transform duration-300 z-[100] flex flex-col">
                <div class="p-5 border-b border-slate-100 bg-slate-50/80 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-lg">Navigasi Soal</h3>
                        <p class="text-xs text-slate-500 font-medium">Klik nomor untuk berpindah</p>
                    </div>
                    <button type="button" id="closeSidebar" class="md:hidden w-8 h-8 flex items-center justify-center bg-white border border-slate-200 rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-500 transition shadow-sm">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-6 flex-1 overflow-y-auto w-full custom-scrollbar">
                    <div class="grid grid-cols-5 gap-3 mb-8">
                        @foreach($exam->questions as $index => $question)
                        @php
                            $isAnswered = in_array($question->id, $existingAnswers ?? []);
                        @endphp
                        <button type="button" onclick="goTo({{ $index + 1 }})" class="nav-item group relative w-full aspect-square rounded-xl border-2 border-slate-100 bg-white text-slate-600 font-bold hover:border-blue-200 hover:text-blue-600 transition-all duration-200 flex flex-col items-center justify-center text-sm shadow-sm {{ $isAnswered ? 'answered' : '' }} group-[.doubt]:bg-amber-100 group-[.doubt]:border-amber-300 group-[.doubt]:text-amber-700" data-idx="{{ $index + 1 }}">
                            <span>{{ $index + 1 }}</span>
                            <!-- Status Indicator Line -->
                            <div class="absolute bottom-1 w-1.5 h-1.5 rounded-full bg-slate-200 group-[.answered]:bg-emerald-500 transition-colors"></div>
                        </button>
                        @endforeach
                    </div>
                </div>

                <div class="p-5 border-t border-slate-100 bg-slate-50/50 space-y-4">
                    <div class="grid grid-cols-4 gap-2 text-[10px] font-bold text-slate-500 text-center uppercase tracking-wider">
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-6 h-1 bg-blue-500 rounded-full"></div>
                            Aktif
                        </div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-6 h-1 bg-emerald-500 rounded-full"></div>
                            Dijawab
                        </div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-6 h-1 bg-amber-500 rounded-full"></div>
                            Ragu
                        </div>
                        <div class="flex flex-col items-center gap-1">
                            <div class="w-6 h-1 bg-slate-200 rounded-full"></div>
                            Kosong
                        </div>
                    </div>
                    
                    <button type="button" id="stopExamBtn" class="w-full py-4 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-2xl hover:shadow-lg hover:shadow-red-200 hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-2 group">
                        <span class="group-hover:tracking-wider transition-all">SELESAI UJIAN</span>
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-flag-checkered text-xs"></i>
                        </div>
                    </button>
                </div>
            </aside>
            
            <!-- Mobile Overlay -->
            <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 hidden md:hidden transition-opacity duration-300"></div>
        </form>
    </main>

    <!-- Footer Controls -->
    <footer class="bg-white border-t border-slate-200 p-4 md:p-5 shrink-0 z-30 shadow-[0_-5px_20px_rgba(0,0,0,0.03)]">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <button type="button" id="prevBtn" onclick="moveSlide(-1)" class="hidden items-center gap-3 px-6 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 hover:border-slate-300 hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed transition-all active:scale-95 group sm:flex">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                <span class="hidden sm:inline">Sebelumnya</span>
            </button>
            <button type="button" id="prevBtnMobile" onclick="moveSlide(-1)" class="flex sm:hidden items-center justify-center p-3 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 disabled:opacity-40">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <!-- Ragu-ragu Button (Footer) -->
            <button type="button" id="doubtBtn" onclick="toggleDoubt()" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-50 text-amber-700 font-bold border border-amber-200 hover:bg-amber-100 transition-all active:scale-95 shadow-sm">
                <i class="fa-regular fa-flag doubt-icon"></i>
                <span class="doubt-text hidden sm:inline">Ragu-ragu</span>
            </button>

            <button type="button" id="nextBtn" onclick="moveSlide(1)" class="flex items-center gap-3 px-8 py-3 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 hover:shadow-lg hover:shadow-slate-200 disabled:opacity-40 disabled:cursor-not-allowed transition-all active:scale-95 group transform">
                <span class="hidden sm:inline">Selanjutnya</span>
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </footer>

    <!-- Confirmation Modal -->
    <div id="stopModal" class="fixed inset-0 z-[110] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="stopModalBackdrop"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-sm rounded-[2rem] shadow-2xl p-8 text-center transform scale-90 opacity-0 transition-all duration-300" id="stopModalContent">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner animate-bounce">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">Akhiri Ujian?</h3>
                <p class="text-slate-500 mb-8 leading-relaxed">Pastikan seluruh jawaban Anda sudah terisi dengan benar. Aksi ini tidak dapat dibatalkan.</p>
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" id="cancelStopBtn" class="py-3.5 bg-white border-2 border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-colors">Nanti Dulu</button>
                    <button type="button" id="confirmStopBtn" class="py-3.5 bg-red-600 text-white font-bold rounded-xl shadow-lg shadow-red-200 hover:bg-red-700 transition-colors">Ya, Kumpulkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-white/90 backdrop-blur-md z-[120] hidden flex-col items-center justify-center">
        <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mb-4"></div>
        <h3 class="font-bold text-slate-700 text-lg animate-pulse">Mengirim Jawaban...</h3>
    </div>

    <!-- Fullscreen Enforcement Overlay -->
    <div id="fullscreenOverlay" class="fixed inset-0 bg-slate-900/95 backdrop-blur-lg z-[130] flex flex-col items-center justify-center p-6 text-center">
        <div class="w-24 h-24 bg-red-500/10 rounded-full flex items-center justify-center mb-8 animate-pulse text-red-500">
            <i class="fa-solid fa-expand text-4xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-white mb-4">Mode Fullscreen Diperlukan</h2>
        <p class="text-slate-300 max-w-lg mb-8 text-lg leading-relaxed">
            Demi keamanan, browser mewajibkan interaksi pengguna untuk masuk ke mode layar penuh.<br>
            <span class="text-yellow-400 font-bold">Silakan klik tombol di bawah ini untuk memulai ujian.</span>
        </p>
        <button id="enableFullscreenBtn" class="px-8 py-4 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 hover:scale-105 transition-all text-lg flex items-center gap-3">
            <i class="fa-solid fa-expand"></i> Aktifkan Fullscreen
        </button>
    </div>

    <!-- Violation Warning Modal -->
    <div id="violationModal" class="fixed inset-0 bg-red-900/40 backdrop-blur-md z-[125] hidden items-center justify-center p-4">
        <div class="bg-white max-w-sm w-full rounded-2xl p-6 shadow-2xl border-l-4 border-red-500 transform scale-100 animate-[shake_0.5s_ease-in-out]">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center shrink-0 text-xl font-bold">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg mb-1">Peringatan Keamanan!</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Terdeteksi aktivitas mencurigakan (pindah tab atau window). Aktivitas ini tercatat oleh sistem.
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button onclick="document.getElementById('violationModal').classList.add('hidden')" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-lg hover:bg-slate-800 transition">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        // Data & Variables
        let currentIdx = 1;
        const totalQuestions = {{ $exam->questions->count() }};
        const examId = {{ $exam->id }};
        const csrfToken = '{{ csrf_token() }}';
        const saveAnswerUrl = '{{ route("student.exam.saveAnswer", $exam->id) }}';
        const toggleDoubtUrl = '{{ route("student.exam.toggleDoubt", $exam->id) }}';
        
        // Doubt/Ragu-ragu tracking
        let doubtedQuestions = new Set(@json($doubtQuestions));
        console.log('Initial Doubts:', [...doubtedQuestions]);
        
        // Helper to update visual style
        function updateDoubtVisuals(idx, isDoubt) {
            const navItem = document.querySelector(`.nav-item[data-idx="${idx}"]`);
            if (!navItem) return;
            
            if (isDoubt) {
                // Apply doubt style (Yellow Box)
                navItem.classList.remove('bg-white', 'border-slate-100', 'text-slate-600');
                navItem.classList.add('doubt', 'bg-amber-100', 'border-amber-300', 'text-amber-700');
                
                // Force inline style to ensure visibility
                navItem.style.backgroundColor = '#fef3c7'; // amber-100
                navItem.style.borderColor = '#fcd34d'; // amber-300
                navItem.style.color = '#b45309'; // amber-700
            } else {
                // Revert to normal style (White Box)
                navItem.classList.remove('doubt', 'bg-amber-100', 'border-amber-300', 'text-amber-700');
                navItem.classList.add('bg-white', 'border-slate-100', 'text-slate-600');
                
                // Remove inline style
                navItem.style.backgroundColor = '';
                navItem.style.borderColor = '';
                navItem.style.color = '';
            }
        }

        // Apply initial doubt styling
        doubtedQuestions.forEach(idx => updateDoubtVisuals(idx, true));
        
        function toggleDoubt(qIdx = null) {
            // Use currentIdx if qIdx not provided (clicked from footer)
            const index = qIdx || currentIdx;
            
            const navItem = document.querySelector(`.nav-item[data-idx="${index}"]`);
            const footerBtn = document.getElementById('doubtBtn');
            const footerIcon = footerBtn.querySelector('.doubt-icon');
            const footerText = footerBtn.querySelector('.doubt-text');
            
            if (doubtedQuestions.has(index)) {
                // Remove doubt
                doubtedQuestions.delete(index);
                updateDoubtVisuals(index, false);
                
                // Only update footer button if we are currently on that question
                if (index === currentIdx) {
                    footerIcon.className = 'fa-regular fa-flag doubt-icon';
                    footerText.textContent = 'Ragu-ragu';
                    footerBtn.classList.remove('bg-amber-100', 'border-amber-300', 'text-amber-800');
                    footerBtn.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-700');
                }
            } else {
                // Add doubt
                doubtedQuestions.add(index);
                updateDoubtVisuals(index, true);
                
                // Only update footer button if we are currently on that question
                if (index === currentIdx) {
                    footerIcon.className = 'fa-solid fa-flag doubt-icon';
                    footerText.textContent = 'Hapus Ragu';
                    footerBtn.classList.remove('bg-amber-50', 'border-amber-200', 'text-amber-700');
                    footerBtn.classList.add('bg-amber-100', 'border-amber-300', 'text-amber-800');
                }
            }

            // Sync with server
            fetch(toggleDoubtUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ q_index: index })
            })
            .then(res => res.json())
            .then(data => console.log('Doubt synced:', data))
            .catch(err => console.error('Fail sync doubt:', err));
        }
        
        // Server-side calculated remaining time (in seconds)
        var durationSeconds = {{ $remainingSeconds }};
        
        // Timer Logic
        let timeLeft = durationSeconds;
        const timerEl = document.getElementById('timer');
        
        function updateTimer() {
            const h = Math.floor(timeLeft / 3600);
            const m = Math.floor((timeLeft % 3600) / 60);
            const s = timeLeft % 60;
            
            const timeString = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            timerEl.textContent = timeString;
            
            // Visual warning when time is low (less than 5 mins)
            if (timeLeft < 300) {
                timerEl.classList.add('text-red-600', 'animate-pulse');
                timerEl.parentElement.classList.add('border-red-200', 'bg-red-50');
            }

            if (timeLeft > 0) {
                timeLeft--;
                setTimeout(updateTimer, 1000);
            } else {
                alert("Waktu Habis! Jawaban Anda akan dikirim otomatis.");
                submitExam();
            }
        }
        updateTimer();

        // UI Logic
        function updateUI() {
            // Cards
            document.querySelectorAll('.question-container').forEach(el => el.classList.remove('active'));
            
            // Sidebar Active State
            document.querySelectorAll('.nav-item').forEach(el => {
                el.classList.remove('active', 'ring-2', 'ring-blue-500', 'border-blue-500');
                if (parseInt(el.dataset.idx) === currentIdx) {
                    el.classList.add('active', 'ring-2', 'ring-blue-500', 'border-blue-500');
                }
            });

            // Update Footer Doubt Button State
            const footerBtn = document.getElementById('doubtBtn');
            const footerIcon = footerBtn.querySelector('.doubt-icon');
            const footerText = footerBtn.querySelector('.doubt-text');
            
            if (doubtedQuestions.has(currentIdx)) {
                footerIcon.className = 'fa-solid fa-flag doubt-icon';
                footerText.textContent = 'Hapus Ragu';
                footerBtn.classList.remove('bg-amber-50', 'border-amber-200', 'text-amber-700');
                footerBtn.classList.add('bg-amber-100', 'border-amber-300', 'text-amber-800');
            } else {
                footerIcon.className = 'fa-regular fa-flag doubt-icon';
                footerText.textContent = 'Ragu-ragu';
                footerBtn.classList.remove('bg-amber-100', 'border-amber-300', 'text-amber-800');
                footerBtn.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-700');
            }

            // Buttons Buttons
            document.getElementById('prevBtn').disabled = currentIdx === 1;
            document.getElementById('prevBtnMobile').disabled = currentIdx === 1;
            const activeCard = document.querySelector(`.question-container[data-id="${currentIdx}"]`);
            if(activeCard) {
                activeCard.classList.add('active');
                // Scroll to top
                document.getElementById('mainScroll').scrollTop = 0;
            }
            
            // Sidebar Nav Items
            document.querySelectorAll('.nav-item').forEach(el => {
                el.classList.remove('active');
                if (parseInt(el.dataset.idx) === currentIdx) {
                    el.classList.add('active');
                }
            });

            // Buttons
            document.getElementById('prevBtn').disabled = currentIdx === 1;
            const nextBtn = document.getElementById('nextBtn');
            if (currentIdx === totalQuestions) {
                nextBtn.innerHTML = '<span class="hidden sm:inline">Selesai Ujian</span> <i class="fa-solid fa-flag-checkered ml-2"></i>';
                nextBtn.classList.replace('bg-slate-900', 'bg-gradient-to-r');
                nextBtn.classList.add('from-red-500', 'to-pink-600', 'text-white');
                nextBtn.classList.replace('hover:bg-slate-800', 'hover:shadow-lg');
                nextBtn.onclick = () => {
                   requestFinishExam();
                };
            } else {
                nextBtn.innerHTML = '<span class="hidden sm:inline">Selanjutnya</span> <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform ml-2"></i>';
                nextBtn.classList.replace('bg-emerald-600', 'bg-slate-900');
                nextBtn.classList.replace('hover:bg-emerald-700', 'hover:bg-slate-800');
                nextBtn.onclick = () => moveSlide(1);
            }
            
            // Progress Bar
            const progress = ((currentIdx) / totalQuestions) * 100;
            document.getElementById('mobileProgressBar').style.width = `${progress}%`;
            document.getElementById('mobileProgressText').textContent = `${currentIdx}/${totalQuestions}`;
        }

        function moveSlide(step) {
            if (currentIdx + step > 0 && currentIdx + step <= totalQuestions) {
                saveAllEssays(); // Auto-save essays before navigating
                currentIdx += step;
                updateUI();
            }
        }

        function submitExam() {
            saveAllEssays(); // Auto-save essays before submitting
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('loadingOverlay').classList.add('flex');
            document.getElementById('examForm').submit();
        }

        function goTo(idx) {
            saveAllEssays(); // Auto-save essays before navigating
            currentIdx = idx;
            updateUI();
            closeSidebar();
        }

        // Sidebar Handling
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        function openSidebar() {
            sidebar.classList.remove('translate-x-full');
            sidebar.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.remove('opacity-0'), 10);
        }
        
        function closeSidebar() {
            sidebar.classList.add('translate-x-full');
            sidebar.classList.remove('translate-x-0');
            overlay.classList.add('opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }

        document.getElementById('toggleSidebar').addEventListener('click', openSidebar);
        document.getElementById('closeSidebar').addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // Auto-save function
        let saveTimeout = null;
        function autoSaveAnswer(questionId, answer) {
            // Debounce to avoid too many requests
            if (saveTimeout) clearTimeout(saveTimeout);
            
            saveTimeout = setTimeout(() => {
                fetch(saveAnswerUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        question_id: questionId,
                        answer: answer
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Auto-saved:', questionId, data.saved);
                })
                .catch(err => {
                    console.error('Auto-save failed:', err);
                });
            }, 500); // 500ms debounce
        }
        
        // Get answer from a question container
        function getAnswerFromContainer(container, questionId) {
            // Radio buttons
            const checkedRadio = container.querySelector(`input[type="radio"][name="answers[${questionId}]"]:checked`);
            if (checkedRadio) return checkedRadio.value;
            
            // Checkboxes
            const checkboxes = container.querySelectorAll(`input[type="checkbox"][name="answers[${questionId}][]"]:checked`);
            if (checkboxes.length > 0) {
                return Array.from(checkboxes).map(cb => cb.value);
            }
            
            // Matching (selects)
            const selects = container.querySelectorAll(`select[name^="answers[${questionId}]"]`);
            if (selects.length > 0) {
                const matchObj = {};
                selects.forEach(sel => {
                    // Extract option ID from name like answers[123][456]
                    const match = sel.name.match(/answers\[\d+\]\[(\d+)\]/);
                    if (match) {
                        matchObj[match[1]] = sel.value;
                    }
                });
                return matchObj;
            }
            
            // Essay (textarea)
            const textarea = container.querySelector(`textarea[name="answers[${questionId}]"]`);
            if (textarea) return textarea.value;
            
            return null;
        }
        
        // Sidebar Answer Tracking + Auto-save (non-essay types only)
        document.querySelectorAll('.question-container input, .question-container select').forEach(input => {
            input.addEventListener('change', () => {
                const container = input.closest('.question-container');
                if(container) {
                    const qIdx = container.dataset.id;
                    const navItem = document.querySelector(`.nav-item[data-idx="${qIdx}"]`);
                    
                    // Find the actual question ID from the input name
                    let questionId = null;
                    const nameMatch = input.name.match(/answers\[(\d+)\]/);
                    if (nameMatch) questionId = nameMatch[1];
                    
                    if(navItem) {
                        const hasAnswer = checkQuestionAnswered(container);
                        if(hasAnswer) {
                            navItem.classList.add('answered');
                        } else {
                            navItem.classList.remove('answered');
                        }
                    }
                    
                    // Auto-save for non-essay types
                    if (questionId) {
                        const answer = getAnswerFromContainer(container, questionId);
                        autoSaveAnswer(questionId, answer);
                    }
                }
            });
        });
        
        // Essay: Update sidebar status on input (no auto-save)
        document.querySelectorAll('.essay-textarea').forEach(textarea => {
            textarea.addEventListener('input', () => {
                const container = textarea.closest('.question-container');
                if (container) {
                    const qIdx = container.dataset.id;
                    const navItem = document.querySelector(`.nav-item[data-idx="${qIdx}"]`);
                    if (navItem) {
                        if (textarea.value.trim().length > 0) {
                            navItem.classList.add('answered');
                        } else {
                            navItem.classList.remove('answered');
                        }
                    }
                }
            });
        });
        
        // Manual save for essay
        function saveEssay(questionId) {
            const textarea = document.querySelector(`textarea[data-question-id="${questionId}"]`);
            const statusEl = document.getElementById(`essay-status-${questionId}`);
            
            if (!textarea) return;
            
            // Show saving indicator
            statusEl.textContent = 'Menyimpan...';
            statusEl.className = 'text-xs mt-2 text-blue-600';
            
            fetch(saveAnswerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    question_id: questionId,
                    answer: textarea.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusEl.textContent = '✓ Tersimpan';
                    statusEl.className = 'text-xs mt-2 text-emerald-600 font-medium';
                    setTimeout(() => {
                        statusEl.className = 'text-xs mt-2 hidden';
                    }, 2000);
                }
            })
            .catch(err => {
                statusEl.textContent = '✗ Gagal menyimpan';
                statusEl.className = 'text-xs mt-2 text-red-600';
            });
        }
        
        // Auto-save all essays when navigating between questions
        function saveAllEssays() {
            document.querySelectorAll('.essay-textarea').forEach(textarea => {
                const questionId = textarea.dataset.questionId;
                if (questionId && textarea.value.trim().length > 0) {
                    // Silent save (no UI feedback)
                    fetch(saveAnswerUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            question_id: questionId,
                            answer: textarea.value
                        })
                    }).catch(() => {});
                }
            });
        }
        
        // Function to check if a question container has any valid answer
        function checkQuestionAnswered(container) {
            // Check radio buttons
            const checkedRadio = container.querySelector('input[type="radio"]:checked');
            if (checkedRadio) return true;
            
            // Check checkboxes
            const checkedBoxes = container.querySelectorAll('input[type="checkbox"]:checked');
            if (checkedBoxes.length > 0) return true;
            
            // Check textareas (essay)
            const textareas = container.querySelectorAll('textarea');
            for (const ta of textareas) {
                if (ta.value.trim().length > 0) return true;
            }
            
            // Check selects (matching) - must have non-empty value selected
            const selects = container.querySelectorAll('select');
            for (const sel of selects) {
                if (sel.value && sel.value.trim() !== '') return true;
            }
            
            return false;
        }
        
        // Initial check for pre-filled answers (from server)
        document.querySelectorAll('.question-container').forEach(container => {
            const qId = container.dataset.id;
            const navItem = document.querySelector(`.nav-item[data-idx="${qId}"]`);
            if (navItem && checkQuestionAnswered(container)) {
                navItem.classList.add('answered');
            }
        });

        // Modal Handling
        const modal = document.getElementById('stopModal');
        const modalBackdrop = document.getElementById('stopModalBackdrop');
        const modalContent = document.getElementById('stopModalContent');

        // Check and Confirm Finish logic
        function requestFinishExam() {
            let unanswered = 0;
            // Iterate all questions
            document.querySelectorAll('.question-container').forEach(container => {
                 if (!checkQuestionAnswered(container)) {
                     unanswered++;
                 }
            });

            const modalTitle = document.querySelector('#stopModalContent h3');
            const modalDesc = document.querySelector('#stopModalContent p');
            const iconContainer = document.querySelector('#stopModalContent .w-20');
            const icon = iconContainer.querySelector('i');

            if (unanswered > 0) {
                // Warning State
                iconContainer.classList.remove('bg-red-50', 'text-red-500');
                iconContainer.classList.add('bg-amber-50', 'text-amber-500');
                icon.className = 'fa-solid fa-circle-exclamation';
                
                modalTitle.textContent = 'Masih Ada yang Kosong!';
                modalDesc.innerHTML = `Terdapat <strong class="text-red-600 text-lg">${unanswered}</strong> soal yang belum dijawab.<br>Yakin ingin mengumpulkan sekarang?`;
            } else {
                // Good State
                iconContainer.classList.remove('bg-amber-50', 'text-amber-500');
                iconContainer.classList.add('bg-red-50', 'text-red-500');
                icon.className = 'fa-solid fa-triangle-exclamation';
                
                modalTitle.textContent = 'Akhiri Ujian?';
                modalDesc.textContent = 'Pastikan seluruh jawaban Anda sudah terisi dengan benar. Aksi ini tidak dapat dibatalkan.';
            }

            modal.classList.remove('hidden');
            setTimeout(() => {
                modalBackdrop.classList.remove('opacity-0');
                modalContent.classList.remove('opacity-0', 'scale-90');
                modalContent.classList.add('scale-100');
            }, 10);
        }

        document.getElementById('stopExamBtn').addEventListener('click', () => {
            requestFinishExam();
        });

        function closeModal() {
            modalBackdrop.classList.add('opacity-0');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('opacity-0', 'scale-90');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        document.getElementById('cancelStopBtn').addEventListener('click', closeModal);
        document.getElementById('confirmStopBtn').addEventListener('click', submitExam);

        // Init
        updateUI();

        // -------------------------------------------------------------
        // Security & Cheat Prevention Logic
        // -------------------------------------------------------------
        
        const fullscreenOverlay = document.getElementById('fullscreenOverlay');
        const enableFullscreenBtn = document.getElementById('enableFullscreenBtn');
        const violationModal = document.getElementById('violationModal');

        // 1. Fullscreen Enforcement
        function enterFullscreen() {
            const elem = document.documentElement;
            // Try standard
            if (elem.requestFullscreen) {
                elem.requestFullscreen().then(() => {
                    checkFullscreen();
                }).catch(err => {
                    // console.error("Fullscreen blocked (expected on auto-load): ", err);
                    // Do nothing, let overlay show
                });
            } else if (elem.webkitRequestFullscreen) { /* Safari */
                elem.webkitRequestFullscreen();
            } else if (elem.msRequestFullscreen) { /* IE11 */
                elem.msRequestFullscreen();
            }
        }

        function checkFullscreen() {
            // Check standard and vendor prefixes
            const isFullscreen = document.fullscreenElement || 
                               document.webkitFullscreenElement || 
                               document.mozFullScreenElement || 
                               document.msFullscreenElement;

            if (!isFullscreen) {
                // Determine if this is a new exit (to avoid spamming violation count on page load)
                if (fullscreenOverlay.classList.contains('hidden')) {
                     handleViolation(); // Trigger warning modal!
                }
                
                fullscreenOverlay.classList.remove('hidden');
                fullscreenOverlay.classList.add('flex');
            } else {
                fullscreenOverlay.classList.add('hidden');
                fullscreenOverlay.classList.remove('flex');
            }
        }

        enableFullscreenBtn.addEventListener('click', (e) => {
            e.preventDefault();
            enterFullscreen();
        });
        
        document.addEventListener('fullscreenchange', checkFullscreen);
        document.addEventListener('webkitfullscreenchange', checkFullscreen);
        document.addEventListener('mozfullscreenchange', checkFullscreen);
        document.addEventListener('MSFullscreenChange', checkFullscreen);
        
        // Polling as backup (every 1s)
        setInterval(checkFullscreen, 1000);
        
        // Attempt auto-fullscreen on load
        window.addEventListener('load', () => {
             enterFullscreen();
             // Force check immediately
             checkFullscreen();
        });

        // 2. Tab Switch / Focus Loss Detection
        let violationCount = 0;
        
        function handleViolation() {
            violationCount++;
            violationModal.classList.remove('hidden');
            violationModal.classList.add('flex');
            
            // Send to server
            fetch('{{ route("student.exam.violation", $exam->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            }).catch(console.error);

            // Optional: Auto close warning after 5 seconds
            setTimeout(() => {
                violationModal.classList.add('hidden');
                violationModal.classList.remove('flex');
            }, 5000);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                handleViolation();
            }
        });

        window.addEventListener('blur', () => {
             // Blur can be triggered by alt-tab or clicking outside
             // We use a small timeout to distinguish between intended navigation vs actual blur
             setTimeout(() => {
                 if (document.activeElement === document.body) {
                     // handleViolation(); // Optional: Blur is stricter than visibilityHidden
                 }
             }, 100);
        });

        // 3. Disable Context Menu & Shortcuts
        document.addEventListener('contextmenu', event => event.preventDefault());
        
        document.onkeydown = function(e) {
            if (e.keyCode == 123) { // F12
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) { // Ctrl+Shift+I
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) { // Ctrl+Shift+C
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) { // Ctrl+Shift+J
                return false;
            }
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) { // Ctrl+U
                return false;
            }
            if (e.ctrlKey && e.keyCode == 'C'.charCodeAt(0)) { // Ctrl+C
                return false;
            }
            if (e.ctrlKey && e.keyCode == 'V'.charCodeAt(0)) { // Ctrl+V
                return false;
            }
        };

        // Prevent Copy/Paste/Cut/Drag
        const contentArea = document.querySelector('main');
        ['copy', 'cut', 'paste', 'dragstart', 'selectstart'].forEach(evt => {
            document.addEventListener(evt, e => {
                e.preventDefault();
                return false;
            });
        });

        // Prevent accidental back/close
        window.onbeforeunload = function() {
            return "Apakah Anda yakin ingin meninggalkan halaman ujian? Jawaban Anda mungkin tidak tersimpan.";
        };
        
        // Custom Refresh Button Logic
        document.getElementById('refreshBtn').addEventListener('click', (e) => {
             e.preventDefault();
             // Disable the warning before reloading
             window.onbeforeunload = null;
             window.location.reload();
        });

        // Remove warning on valid submit
        document.getElementById('examForm').addEventListener('submit', () => {
             window.onbeforeunload = null;
        });
    </script>
</body>
</html>
