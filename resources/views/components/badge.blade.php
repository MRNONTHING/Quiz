@props(['c' => 'sky'])
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-xs font-bold whitespace-nowrap bg-{{ $c }}-50 text-{{ $c }}-700 border-{{ $c }}-200/80 dark:bg-{{ $c }}-950/70 dark:text-{{ $c }}-300 dark:border-{{ $c }}-800/60"><i class="w-1.5 h-1.5 rounded-full bg-{{ $c }}-500"></i>{{ $slot }}</span>
