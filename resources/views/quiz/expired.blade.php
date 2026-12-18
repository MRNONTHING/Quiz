@extends('layouts.app')

@section('title', __('پایان مهلت استفاده از لینک آزمون'))

@section('content')
<div class="max-w-sm mx-auto mt-8 p-7 text-center rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-sm">
    <x-ico i="alert" c="rose" z="w-14 h-14" s="w-7 h-7" class="mx-auto mb-4 !rounded-2xl" />
    <h1 class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white mb-2">{{ __('سقف مجاز ورود به آزمون تکمیل شده است') }}</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-5">{{ __('شما قبلاً به حداکثر تعداد دفعات مجاز از این لینک آزمون استفاده کرده‌اید و امکان ورود مجدد وجود ندارد.') }}</p>
    <p class="p-3 rounded-xl text-xs text-slate-600 dark:text-slate-400 leading-relaxed bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800">{{ __('در صورت نیاز به بررسی یا دریافت لینک جدید، با واحد آموزش اداره آموزش و پرورش تماس بگیرید.') }}</p>
</div>
@endsection
