@extends('layouts.admin')

@section('content')
<div class="space-y-5">
    <div class="animate-fade-in-up relative overflow-hidden flex flex-wrap items-center justify-between gap-4 p-5 rounded-2xl bg-gradient-to-l from-sky-600 to-indigo-700 text-white shadow-sm">
        <div class="absolute -top-12 -left-10 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative">
            <h1 class="text-lg font-extrabold tracking-tight mb-1">{{ __('سلام :name عزیز', ['name' => auth()->user()->name]) }}</h1>
            <p class="text-sm text-white/85 leading-relaxed max-w-xl">{{ __('به پنل مدیریت سامانه آزمون خوش آمدید. برای ثبت کارمند جدید، مشاهده نتایج یا تغییر تنظیمات، یکی از گزینه‌های زیر را انتخاب کنید.') }}</p>
        </div>
        <div class="relative flex gap-2">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-sm !h-9 bg-white text-sky-700 hover:bg-sky-50"><x-icon i="userplus" />{{ __('ثبت کارمند') }}</a>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-sm !h-9 bg-white/15 hover:bg-white/25 text-white border border-white/25"><x-icon i="cog" />{{ __('تنظیمات') }}</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat :label="__('کل کارمندان ثبت‌شده')" i="users" :d="75">{{ $stats['total'] }}</x-stat>
        <x-stat :label="__('قبول‌شدگان')" i="ok" c="emerald" :d="150">{{ $stats['passed'] }}</x-stat>
        <x-stat :label="__('در انتظار آزمون')" i="clock" c="amber" :d="225">{{ $stats['pending'] }}</x-stat>
        <x-stat :label="__('مردودین')" i="no" c="rose" :d="300">{{ $stats['failed'] }}</x-stat>
    </div>
</div>
@endsection
