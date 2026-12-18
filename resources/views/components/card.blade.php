@props(['title', 'sub' => null, 'i' => null, 'c' => 'sky'])
<section {{ $attributes->merge(['class' => 'scroll-mt-24 bg-white dark:bg-slate-900/90 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm animate-fade-in-up']) }}>
    <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 mb-4 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center gap-3">
            @if($i)<x-ico :i="$i" :c="$c" />@endif
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $title }}</h2>
                @if($sub)<p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $sub }}</p>@endif
            </div>
        </div>
        @isset($actions){{ $actions }}@endisset
    </div>
    {{ $slot }}
</section>
