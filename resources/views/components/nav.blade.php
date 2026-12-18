@props(['href', 'i', 'on' => false])
<a href="{{ $href }}" class="group flex items-center gap-3 h-10 px-3.5 rounded-xl text-sm font-bold transition-all duration-200 active:scale-[0.98] motion-reduce:transition-none {{ $on ? 'bg-gradient-to-l from-sky-600 to-indigo-600 text-white shadow-sm shadow-sky-600/25' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
    <x-icon :i="$i" class="transition-transform duration-200 group-hover:-translate-x-0.5 motion-reduce:transition-none {{ $on ? '' : 'text-slate-400 group-hover:text-sky-600 dark:group-hover:text-sky-400' }}" />
    <span>{{ $slot }}</span>
</a>
