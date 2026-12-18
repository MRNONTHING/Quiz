@extends('layouts.app')

@section('title', __('جلسه آزمون آنلاین'))

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="sticky top-[4.75rem] z-20 p-4 mb-5 rounded-2xl bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div class="flex items-center gap-3">
                <x-ico i="user" />
                <div class="leading-tight">
                    <span class="block text-xs text-slate-500 dark:text-slate-400">{{ __('داوطلب گرامی:') }}</span>
                    <b class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $employee->first_name }} {{ $employee->last_name }}</b>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Countdown Timer Badge -->
                <div id="timerBox" class="inline-flex items-center gap-1.5 h-9 px-3 rounded-xl text-xs font-bold bg-sky-50 dark:bg-sky-950/70 border border-sky-200/80 dark:border-sky-800/80 text-sky-700 dark:text-sky-300 transition-colors duration-300">
                    <x-icon i="clock" class="w-4 h-4 shrink-0" />
                    <span>{{ __('زمان باقی‌مانده:') }}</span>
                    <strong id="timerDisplay" dir="ltr" class="font-mono text-sm tracking-wider">--:--</strong>
                </div>

                <!-- Answered Questions Counter -->
                <div class="inline-flex items-center gap-1.5 h-9 px-3 rounded-xl text-xs font-semibold bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                    <x-icon i="ok" class="text-emerald-600 dark:text-emerald-400" />
                    {{ __('پاسخ داده‌شده:') }} <strong id="answeredCount" class="text-emerald-600 dark:text-emerald-400">0</strong> {{ __('از') }} <strong class="text-slate-900 dark:text-white">{{ count($questions) }}</strong> {{ __('سوال') }}
                </div>
            </div>
        </div>

        <div class="h-1.5 mb-3 rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800">
            <div id="examProgressBar" class="h-full rounded-full bg-gradient-to-l from-emerald-500 to-sky-600 transition-all duration-300 ease-out" style="width: 0%"></div>
        </div>

        <div class="flex flex-wrap gap-1.5">
            @foreach($questions as $index => $q)
                <a href="#question-{{ $index }}" id="nav-q-{{ $index }}" class="w-7 h-7 rounded-lg text-xs font-bold flex items-center justify-center border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 hover:border-sky-500 hover:text-sky-600 transition-all duration-200">{{ $index + 1 }}</a>
            @endforeach
        </div>
    </div>

    <form id="quizForm" action="{{ route('quiz.submit', $employee->unique_token) }}" method="POST"
          onsubmit="return isAutoSubmitting || confirm({{ json_encode(__('آیا از ثبت نهایی پاسخ‌ها و پایان آزمون اطمینان دارید؟')) }});" class="space-y-4">
        @csrf
        @foreach($questions as $index => $question)
            <div id="question-{{ $index }}" class="scroll-mt-44 p-5 rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-sm transition-colors duration-200 hover:border-slate-300 dark:hover:border-slate-700">
                <div class="flex items-start gap-3 mb-4">
                    <b class="w-7 h-7 rounded-lg shrink-0 flex items-center justify-center text-xs bg-sky-50 dark:bg-sky-950/70 text-sky-600 dark:text-sky-400 border border-sky-100 dark:border-sky-900/60">{{ $index + 1 }}</b>
                    <p class="text-sm sm:text-base font-bold leading-relaxed text-slate-900 dark:text-white">{{ $question['q'] }}</p>
                </div>
                <div class="space-y-2 sm:ps-10">
                    @foreach($question['options'] as $optIndex => $optionText)
                        <label class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl cursor-pointer border border-slate-200/90 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-950/50 hover:border-sky-300 dark:hover:border-sky-700 hover:bg-sky-50/60 dark:hover:bg-sky-950/30 transition-all duration-200 has-[:checked]:bg-sky-50 dark:has-[:checked]:bg-sky-950/60 has-[:checked]:border-sky-500 has-[:checked]:ring-4 has-[:checked]:ring-sky-500/15">
                            <input type="radio" name="answers[{{ $index }}]" value="{{ $optIndex }}" data-question="{{ $index }}" onchange="updateExamProgress()" class="w-4 h-4 shrink-0 accent-sky-600">
                            <span class="text-sm font-medium leading-relaxed text-slate-700 dark:text-slate-200">{{ $optionText }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" id="submitBtn" class="btn btn-p w-full !h-12"><x-icon i="ok" />{{ __('ثبت نهایی پاسخ‌ها و مشاهده کارنامه') }}</button>
    </form>
</div>

@push('scripts')
<script>
    const totalQuestions = {{ count($questions) }};
    const pillBase = 'w-7 h-7 rounded-lg text-xs font-bold flex items-center justify-center border transition-all duration-200 ';
    const pillOff = pillBase + 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 hover:border-sky-500 hover:text-sky-600';
    const pillOn = pillBase + 'border-emerald-600 bg-emerald-600 text-white shadow-sm';

    function updateExamProgress() {
        const answered = new Set([...document.querySelectorAll('input[type="radio"]:checked')].map(r => r.dataset.question));
        document.getElementById('answeredCount').textContent = answered.size;
        document.getElementById('examProgressBar').style.width = (totalQuestions ? Math.round((answered.size / totalQuestions) * 100) : 0) + '%';
        for (let i = 0; i < totalQuestions; i++) {
            const pill = document.getElementById('nav-q-' + i);
            if (pill) pill.className = answered.has(String(i)) ? pillOn : pillOff;
        }
    }

    // Server-synced countdown timer
    let isAutoSubmitting = false;
    const totalSeconds = {{ (int) ($remainingSeconds ?? 900) }};
    const endTime = Date.now() + (totalSeconds * 1000);
    const timerDisplay = document.getElementById('timerDisplay');
    const timerBox = document.getElementById('timerBox');

    function formatTime(sec) {
        const hrs = Math.floor(sec / 3600);
        const mins = Math.floor((sec % 3600) / 60);
        const secs = sec % 60;
        if (hrs > 0) {
            return String(hrs).padStart(2, '0') + ':' + String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        }
        return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }

    function tickTimer() {
        const remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));
        timerDisplay.textContent = formatTime(remaining);

        // Turn red and pulse in the last 60 seconds
        if (remaining <= 60 && remaining > 0) {
            timerBox.className = 'inline-flex items-center gap-1.5 h-9 px-3 rounded-xl text-xs font-bold bg-rose-50 dark:bg-rose-950/80 border border-rose-300 dark:border-rose-800 text-rose-600 dark:text-rose-400 animate-pulse';
        }

        if (remaining <= 0) {
            clearInterval(timerInterval);
            if (!isAutoSubmitting) {
                isAutoSubmitting = true;
                const btn = document.getElementById('submitBtn');
                if (btn) btn.disabled = true;
                document.getElementById('quizForm').submit();
            }
        }
    }

    tickTimer();
    const timerInterval = setInterval(tickTimer, 1000);
</script>
@endpush
@endsection
