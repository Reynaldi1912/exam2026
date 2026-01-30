@php
    $answerRecord = $userAnswers[$question->id] ?? null;
    $userAnswer = $answerRecord ? $answerRecord->answer : null;
    $currentScore = $answerRecord ? $answerRecord->score_obtained : 0;
    
    // Decode answer if json
    $decodedAnswer = is_string($userAnswer) ? json_decode($userAnswer, true) : $userAnswer;
    if (json_last_error() !== JSON_ERROR_NONE) {
        $decodedAnswer = $userAnswer;
    }
@endphp

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col md:flex-row">
    <!-- Question & Answer Section -->
    <div class="flex-1 p-6 border-b md:border-b-0 md:border-r border-slate-100">
        <div class="flex items-start gap-3 mb-4">
            <span class="flex-shrink-0 w-8 h-8 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center font-bold text-sm">
                {{ $question->id }}
            </span>
            <div class="prose prose-sm max-w-none text-slate-800">
                {!! $question->content !!}
            </div>
        </div>

        <div class="mt-6 bg-slate-50 rounded-xl p-5 border border-slate-100">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Jawaban Peserta</h4>
            
            @if(!$answerRecord)
                <div class="text-slate-400 italic">Tidak menjawab</div>
            @elseif($question->type === 'essay' || $question->type === 'short_essay')
                <div class="whitespace-pre-wrap text-slate-700 font-medium font-serif leading-relaxed bg-white p-4 rounded-lg border border-slate-200">{!! $userAnswer !!}</div>
            @elseif($question->type === 'choice')
                <div class="text-slate-700 font-medium">
                    Operasi Pilihan: <span class="font-mono bg-white px-2 py-1 rounded border">{{ strip_tags($userAnswer) }}</span>
                </div>
            @elseif($question->type === 'matching')
                <div class="space-y-1">
                    @if(is_array($decodedAnswer))
                        @foreach($decodedAnswer as $left => $right)
                            <div class="flex items-center gap-2 text-sm">
                                <span class="bg-white px-2 py-1 rounded border border-slate-200 text-slate-600">{!! str_replace(['<p>', '</p>'], '', $left) !!}</span>
                                <i class="fa-solid fa-arrow-right text-slate-300 text-xs"></i>
                                <span class="bg-blue-50 px-2 py-1 rounded border border-blue-100 text-blue-700 font-bold">{!! str_replace(['<p>', '</p>'], '', $right) !!}</span>
                            </div>
                        @endforeach
                    @else
                        {{ strip_tags(json_encode($decodedAnswer)) }}
                    @endif
                </div>
            @else
                <div class="text-slate-700">{{ is_array($decodedAnswer) ? json_encode($decodedAnswer) : strip_tags($decodedAnswer) }}</div>
            @endif
        </div>
    </div>

    <!-- Grading Section -->
    <div class="w-full md:w-64 bg-slate-50 p-6 flex flex-col justify-center">
        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nilai</label>
        <div class="flex items-center gap-2">
            <input type="number" name="scores[{{ $question->id }}]" value="{{ $currentScore }}" step="0.1" min="0" 
                   class="w-full text-2xl font-bold text-center border-2 border-slate-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition py-3 text-slate-700">
        </div>
        
        @if($question->type === 'essay' || $question->type === 'short_essay')
            <div class="mt-2 text-xs text-center text-blue-600 bg-blue-50 py-1 rounded">Perlu Koreksi Manual</div>
        @else
            <div class="mt-2 text-xs text-center text-slate-400">Otomatis / {{ $question->score }} Poin</div>
        @endif
    </div>
</div>
