@props(['action'])
<x-card :title="__('بارگذاری بانک سوالات (JSON)')" :sub="__('جایگزینی فایل سوالات استاندارد سامانه')" i="upload" c="emerald" {{ $attributes }}>
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-3.5">
        @csrf
        <label class="group flex flex-col items-center justify-center gap-1 p-5 text-center rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-950/50 hover:border-sky-500 cursor-pointer transition-colors duration-200">
            <x-ico i="doc" c="emerald" z="w-10 h-10" s="w-5 h-5" class="mb-1 transition-transform duration-200 group-hover:scale-110 motion-reduce:transition-none" />
            <span id="selectedFileName" class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('برای انتخاب فایل JSON کلیک کنید') }}</span>
            <span class="text-xs text-slate-400">questions.json</span>
            <input type="file" name="questions_file" accept=".json,application/json" required class="hidden"
                onchange="document.getElementById('selectedFileName').textContent = this.files[0]?.name || {{ json_encode(__('برای انتخاب فایل JSON کلیک کنید')) }}">
        </label>
        <p class="text-xs text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 rounded-xl p-3 leading-relaxed">
            {{ __('فایل JSON باید شامل آرایه‌ای از سوالات با کلیدهای') }}
            @foreach(['id', 'q', 'options', 'a'] as $k)<code class="font-mono font-bold text-sky-600 dark:text-sky-400">{{ $k }}</code>{{ $loop->last ? '' : __('،') }} @endforeach
            {{ __('(شماره گزینه صحیح از صفر) باشد.') }}
        </p>
        <button type="submit" class="btn btn-p"><x-icon i="upload" />{{ __('آپلود و جایگزینی سوالات') }}</button>
    </form>
</x-card>
