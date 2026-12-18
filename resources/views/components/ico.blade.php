@props(['i', 'c' => 'sky', 'z' => 'w-9 h-9', 's' => 'w-5 h-5'])
<span {{ $attributes->merge(['class' => "$z rounded-xl flex items-center justify-center shrink-0 border bg-$c-50 text-$c-600 border-$c-100 dark:bg-$c-950/70 dark:text-$c-400 dark:border-$c-900/60"]) }}><x-icon :i="$i" :s="$s" /></span>
