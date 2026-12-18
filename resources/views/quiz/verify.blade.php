@extends('layouts.app')

@section('title', __('احراز هویت داوطلب آزمون'))

@section('content')
<div class="max-w-xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-bold">
        @foreach([__('احراز هویت'), __('ویدیو آموزشی'), __('جلسه آزمون'), __('کارنامه')] as $n => $step)
            @if($n)<i class="w-4 sm:w-6 h-px bg-slate-300 dark:bg-slate-700 shrink-0"></i>@endif
            <span class="px-3 py-1 rounded-full whitespace-nowrap {{ $n === 0 ? 'bg-gradient-to-l from-sky-600 to-indigo-600 text-white shadow-sm shadow-sky-600/20' : 'bg-white dark:bg-slate-900/90 text-slate-500 dark:text-slate-400 border border-slate-200/80 dark:border-slate-800' }}">
                {{ $n + 1 }}. {{ $step }}
            </span>
        @endforeach
    </div>

    <x-card :title="__('احراز هویت داوطلب آزمون')" :sub="__('مشخصات را دقیقاً مطابق اطلاعات ثبت‌شده در اداره آموزش و پرورش وارد نمایید')" i="idcard">
        <form action="{{ route('quiz.verify.post', $employee->unique_token) }}" method="POST" class="space-y-3.5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-3.5">
                <x-field :label="__('نام')" name="first_name" value="{{ old('first_name') }}" required />
                <x-field :label="__('نام خانوادگی')" name="last_name" value="{{ old('last_name') }}" required />
                <x-field :label="__('کد ملی (۱۰ رقم)')" name="national_code" value="{{ old('national_code') }}" maxlength="10" dir="ltr" required class="font-mono" />
                <x-field :label="__('سن')" type="number" name="age" value="{{ old('age') }}" min="18" max="100" dir="ltr" required class="font-mono" />
            </div>
            <x-field :label="__('ایمیل')" type="email" name="email" value="{{ old('email') }}" dir="ltr" required class="font-mono" />
            <button type="submit" class="btn btn-p w-full !h-11 !from-emerald-600 !to-emerald-600 hover:!from-emerald-700 hover:!to-emerald-700">
                <span>{{ __('تایید اطلاعات و شروع آزمون') }}</span><x-icon i="arrow" class="rtl:rotate-180" />
            </button>
        </form>
    </x-card>
</div>
@endsection
