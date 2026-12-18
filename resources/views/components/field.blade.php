@props(['label', 'ico' => null, 'toggle' => false])
<label class="block">
    <span class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $label }}</span>
    <span class="relative block">
        @if($ico)<x-icon :i="$ico" class="absolute rtl:right-3.5 ltr:left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" />@endif
        <input {{ $attributes->merge(['type' => 'text'])->class(['inp', 'rtl:pr-10 ltr:pl-10' => $ico, 'rtl:pl-10 ltr:pr-10' => $toggle]) }}>
        @if($toggle)
            <button type="button" onclick="togglePassword('{{ $attributes->get('id') }}')" aria-label="{{ __('نمایش رمز عبور') }}"
                class="absolute rtl:left-3 ltr:right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors cursor-pointer">
                <x-icon i="eye" />
            </button>
        @endif
    </span>
</label>
