@props(['c' => 'emerald', 'i' => 'ok'])
<div class="animate-fade-in-up no-print flex items-start gap-3 p-3.5 mb-5 rounded-xl border text-sm font-semibold shadow-sm bg-{{ $c }}-50 border-{{ $c }}-200 text-{{ $c }}-900 dark:bg-{{ $c }}-950/60 dark:border-{{ $c }}-800/80 dark:text-{{ $c }}-100">
    <x-icon :i="$i" s="w-5 h-5" class="mt-px shrink-0 text-{{ $c }}-600 dark:text-{{ $c }}-400" />
    <div>{{ $slot }}</div>
</div>
