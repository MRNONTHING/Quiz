<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ویدیو آموزشی قبل از آزمون') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-lg max-w-3xl w-full p-6 space-y-5">
        <div class="text-center space-y-1">
            <h1 class="text-xl font-bold text-slate-800">{{ __('ویدیو آموزشی پیش از شروع آزمون') }}</h1>
            <p class="text-sm text-slate-500">
                {{ __(':name عزیز، زمان آزمون شما (:minutes دقیقه) تنها پس از زدن دکمه «شروع آزمون» آغاز می‌شود.', [
                    'name' => $employee->first_name . ' ' . $employee->last_name,
                    'minutes' => $durationMinutes,
                ]) }}
            </p>
        </div>

        @php
            $isDirectVideo = preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $videoUrl);
        @endphp

        <div class="rounded-xl overflow-hidden bg-black aspect-video">
            @if($isDirectVideo)
                <video id="tutorialVideo" class="w-full h-full" controls playsinline>
                    <source src="{{ $videoUrl }}" type="video/mp4">
                    {{ __('مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.') }}
                </video>
            @else
                <iframe src="{{ $videoUrl }}" class="w-full h-full" allowfullscreen frameborder="0"></iframe>
            @endif
        </div>

        @if($isDirectVideo)
            <div class="flex flex-wrap items-center justify-center gap-2">
                <button type="button" onclick="seekVideo(-10)" class="px-3 py-1.5 text-sm bg-slate-200 hover:bg-slate-300 rounded-lg transition">
                    {{ __('۱۰ ثانیه عقب') }}
                </button>
                <button type="button" onclick="seekVideo(10)" class="px-3 py-1.5 text-sm bg-slate-200 hover:bg-slate-300 rounded-lg transition">
                    {{ __('۱۰ ثانیه جلو') }}
                </button>
                <button type="button" onclick="replayVideo()" class="px-3 py-1.5 text-sm bg-slate-200 hover:bg-slate-300 rounded-lg transition">
                    {{ __('پخش مجدد') }}
                </button>
            </div>
        @endif

        <form method="POST" action="{{ route('quiz.start', $employee->unique_token) }}" class="pt-2">
            @csrf
            <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition">
                {{ __('شروع آزمون') }}
            </button>
        </form>
    </div>

    @if($isDirectVideo)
    <script>
        const video = document.getElementById('tutorialVideo');
        function seekVideo(seconds) {
            if (!video) return;
            video.currentTime = Math.max(0, Math.min(video.duration || 0, video.currentTime + seconds));
        }
        function replayVideo() {
            if (!video) return;
            video.currentTime = 0;
            video.play();
        }
    </script>
    @endif
</body>
</html>
