@props(['label', 'i', 'c' => 'sky', 'd' => 0])
<div style="animation-delay: {{ $d }}ms" class="animate-fade-in-up group flex items-center justify-between gap-3 bg-white dark:bg-slate-900/90 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-800 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none">
    <div>
        <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">{{ $label }}</span>
        <b class="text-2xl font-extrabold tabular-nums text-{{ $c }}-600 dark:text-{{ $c }}-400">{{ $slot }}</b>
    </div>
    <x-ico :i="$i" :c="$c" z="w-11 h-11" s="w-6 h-6" class="transition-transform duration-200 group-hover:scale-110 motion-reduce:transition-none" />
</div>
