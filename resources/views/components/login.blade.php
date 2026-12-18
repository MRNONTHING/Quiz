@props(['action', 'heading', 'desc', 'badge', 'btn', 'ulabel' => 'نام کاربری', 'grad' => 'from-sky-600 via-sky-700 to-indigo-800', 'points' => [], 'back' => null, 'backText' => null])
<div class="animate-fade-in-up max-w-3xl mx-auto mt-2 sm:mt-8 grid md:grid-cols-12 bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
    <div class="md:col-span-5 relative overflow-hidden bg-gradient-to-br {{ $grad }} text-white p-7 flex flex-col justify-center gap-4">
        <div class="absolute -bottom-14 -left-14 w-44 h-44 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 mb-4 rounded-full bg-white/15 border border-white/20 text-xs font-bold"><i class="w-1.5 h-1.5 rounded-full bg-emerald-300"></i>{{ $badge }}</span>
            <h1 class="text-xl font-extrabold leading-snug tracking-tight mb-2">{{ $heading }}</h1>
            <p class="text-sm text-white/85 leading-relaxed">{{ $desc }}</p>
        </div>
        @if($points)
            <ul class="relative pt-4 border-t border-white/15 space-y-2 text-xs font-medium text-white/90">
                @foreach($points as $p)<li class="flex items-center gap-2"><x-icon i="check" s="w-4 h-4" class="text-emerald-300" />{{ $p }}</li>@endforeach
            </ul>
        @endif
    </div>

    <div class="md:col-span-7 p-7 sm:p-9 flex flex-col justify-center">
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $heading }}</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 mb-5">{{ __('لطفاً اطلاعات حساب کاربری خود را وارد نمایید') }}</p>

        <form method="POST" action="{{ $action }}" class="space-y-4">
            @csrf
            <x-field :label="__($ulabel)" ico="user" id="username" name="username" value="{{ old('username') }}" required autofocus dir="ltr" />
            <x-field :label="__('رمز عبور')" ico="lock" toggle type="password" id="password" name="password" required dir="ltr" />
            <button type="submit" class="btn btn-p w-full !h-11 mt-1">
                <span>{{ $btn }}</span><x-icon i="arrow" class="rtl:rotate-180" />
            </button>
        </form>

        @if(isset($footer) || $back)
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 text-center text-xs font-semibold">
                @if(isset($footer))
                    {{ $footer }}
                @elseif($back)
                    <a href="{{ $back }}" class="inline-flex items-center gap-1.5 text-slate-500 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors"><x-icon i="back" />{{ $backText }}</a>
                @endif
            </div>
        @endif
    </div>
</div>
