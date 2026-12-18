@extends('layouts.app')

@section('title', __('سامانه جامع آزمون الکترونیک — وزارت آموزش و پرورش'))
@section('brand_title', __('پنجره واحد آزمون الکترونیک'))
@section('brand_subtitle', __('اداره کل آموزش و پرورش'))

@section('header_actions')
    @if (Route::has('admin.login'))
        <a href="{{ route('admin.login') }}" class="btn btn-p !h-9 !px-4 text-xs">{{ __('ورود به سامانه') }}<x-icon i="arrow" class="rtl:rotate-180" /></a>
    @endif
@endsection

@section('content')
<div class="py-6 sm:py-10 space-y-10 max-w-4xl mx-auto">
    <div class="text-center max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-2 px-3 py-1 mb-4 rounded-full border text-xs font-bold bg-sky-50 text-sky-700 border-sky-200/80 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800/70"><i class="w-1.5 h-1.5 rounded-full bg-emerald-500"></i>{{ __('سامانه رسمی سنجش و ارزشیابی کارکنان آموزش و پرورش') }}</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight tracking-tight text-slate-900 dark:text-white mb-3">{{ __('درگاه هوشمند برگزاری آزمون‌های تخصصی و صدور گواهی قبولی') }}</h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ __('بستر یکپارچه ثبت‌نام کارکنان، صدور لینک اختصاصی آزمون آنلاین، تصحیح خودکار و چاپ گواهی رسمی قبولی.') }}</p>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        @foreach([
            ['admin.login', 'team', 'sky', __('پنل ادمین آموزش و پرورش'), __('ثبت مشخصات کارمندان، تولید لینک اختصاصی آزمون و مشاهده وضعیت قبولی و نمرات داوطلبان.'), __('ورود به پنل آموزش و پرورش')],
            ['super.login', 'shield', 'indigo', __('پنل مدیریت کل (سوپرادمین)'), __('تنظیم تعداد سوالات و حدنصاب قبولی، بارگذاری بانک سوالات (JSON) و تعریف ادمین‌ها.'), __('ورود به پنل مدیریت کل')],
        ] as $k => [$r, $ic, $c, $t, $d, $b])
            <div style="animation-delay: {{ ($k + 1) * 75 }}ms" class="animate-fade-in-up group flex flex-col justify-between gap-5 p-5 rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none">
                <div>
                    <x-ico :i="$ic" :c="$c" z="w-11 h-11" s="w-6 h-6" class="mb-4 transition-transform duration-200 group-hover:scale-110 motion-reduce:transition-none" />
                    <h2 class="text-base font-extrabold text-slate-900 dark:text-white mb-1.5">{{ $t }}</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $d }}</p>
                </div>
                <a href="{{ route($r) }}" class="btn btn-p w-full">{{ $b }}<x-icon i="arrow" class="rtl:rotate-180" /></a>
            </div>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        @foreach([
            ['idcard', 'sky', __('احراز هویت دقیق داوطلبان'), __('تطبیق اطلاعات هویتی و کد ملی پیش از آغاز آزمون')],
            ['doc', 'emerald', __('کارنامه و گواهی فوری'), __('تصحیح آنی پاسخ‌ها و صدور گواهی قابل چاپ با شناسه رهگیری')],
            ['link', 'amber', __('مدیریت هوشمند لینک‌ها'), __('کنترل سقف مجاز استفاده از لینک اختصاصی هر کارمند')],
        ] as $k => [$ic, $c, $t, $d])
            <div style="animation-delay: {{ ($k + 2) * 75 }}ms" class="animate-fade-in-up group text-center p-4 rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none">
                <x-ico :i="$ic" :c="$c" class="mx-auto mb-2.5 transition-transform duration-200 group-hover:scale-110 motion-reduce:transition-none" />
                <b class="block text-sm font-bold text-slate-900 dark:text-white mb-1">{{ $t }}</b>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
