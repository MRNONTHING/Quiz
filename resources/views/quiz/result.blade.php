@extends('layouts.app')

@section('title', __('نتیجه آزمون و گواهی قبولی'))

@section('content')
@php $c = $passed ? 'emerald' : 'rose'; @endphp
<div class="max-w-2xl mx-auto space-y-6">
    <div class="no-print p-6 text-center rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <x-ico :i="$passed ? 'ok' : 'no'" :c="$c" z="w-14 h-14" s="w-8 h-8" class="mx-auto mb-4 !rounded-2xl" />
        <h1 class="text-xl font-extrabold tracking-tight mb-1.5 text-{{ $c }}-600 dark:text-{{ $c }}-400">{{ $passed ? __('تبریک! شما در آزمون قبول شدید') : __('متأسفانه حدنصاب قبولی کسب نشد') }}</h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 mb-5">{{ __('تعداد پاسخ‌های صحیح شما:') }} <b class="text-slate-900 dark:text-white">{{ $correctCount }}</b> {{ __('از') }} <b class="text-slate-900 dark:text-white">{{ $total }}</b> {{ __('سوال') }}</p>

        <div class="grid sm:grid-cols-3 gap-3 mb-5">
            @foreach([[__('نمره مکتسبه شما'), $scorePercentage . '%', $c], [__('حداقل نمره قبولی'), $passingPercentage . '%', 'slate'], [__('پاسخ صحیح'), $correctCount . ' / ' . $total, 'sky']] as $k => [$l, $v, $tc])
                <div style="animation-delay: {{ ($k + 1) * 75 }}ms" class="animate-fade-in-up p-3.5 rounded-xl bg-slate-50/80 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md motion-reduce:transition-none">
                    <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1">{{ $l }}</span>
                    <b class="text-xl font-extrabold text-{{ $tc }}-600 dark:text-{{ $tc }}-400">{{ $v }}</b>
                </div>
            @endforeach
        </div>

        <div class="h-2 mb-5 rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800">
            <div class="h-full rounded-full bg-gradient-to-l from-{{ $c }}-500 to-{{ $c }}-400 transition-all duration-500" style="width: {{ min(100, max(0, $scorePercentage)) }}%"></div>
        </div>

        @if($passed)
            <button type="button" onclick="window.print()" class="btn btn-p"><x-icon i="printer" />{{ __('چاپ / ذخیره PDF گواهی قبولی') }}</button>
        @endif
    </div>

    @if($passed)
        <div class="certificate-print relative overflow-hidden p-8 sm:p-10 text-center rounded-2xl bg-white text-slate-900 border-4 border-double border-slate-800 shadow-sm">
            @foreach(['top-3 right-3 border-t-2 border-r-2', 'top-3 left-3 border-t-2 border-l-2', 'bottom-3 right-3 border-b-2 border-r-2', 'bottom-3 left-3 border-b-2 border-l-2'] as $corner)
                <i class="absolute w-6 h-6 border-sky-600/60 {{ $corner }}"></i>
            @endforeach
            <div class="pb-5 mb-6 border-b border-slate-200">
                <p class="text-xs font-semibold text-slate-500 mb-2">{{ __('بسمه تعالی') }}</p>
                <x-ico i="cap" z="w-12 h-12" s="w-6 h-6" class="mx-auto mb-3 !rounded-xl" />
                <h2 class="text-xl font-extrabold">{{ __('گواهی قبولی در آزمون تخصصی کارکنان') }}</h2>
                <p class="text-sm font-medium text-slate-600 mt-1">{{ __('وزارت آموزش و پرورش • اداره آموزش و پرورش') }}</p>
            </div>

            <p class="my-7 text-base sm:text-lg leading-loose text-justify font-medium text-slate-800">
                {{ __('بدین‌وسیله گواهی می‌شود جناب آقای / سرکار خانم') }}
                <b class="underline decoration-sky-400 decoration-2 underline-offset-4">{{ $employee->first_name }} {{ $employee->last_name }}</b>
                {{ __('به سن') }} <b>{{ $employee->age }}</b> {{ __('سال و به شماره ملی') }} <b class="font-mono">{{ $employee->national_code }}</b>
                {{ __('در آزمون الکترونیک تخصصی کارکنان شرکت نموده و با کسب امتیاز') }}
                <b class="text-emerald-700">{{ $scorePercentage }} {{ __('درصد') }}</b>
                {{ __('با موفقیت حدنصاب قبولی را احراز نموده است.') }}
            </p>

            <div class="grid sm:grid-cols-3 gap-3 items-center pt-5 text-xs font-semibold text-slate-600 border-t border-slate-200">
                <div class="sm:text-start">{{ __('تاریخ صدور:') }} <b class="font-mono text-slate-900">{{ now()->format('Y/m/d') }}</b></div>
                <div>{{ __('شناسه رهگیری:') }} <b class="font-mono px-2 py-0.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-900">{{ strtoupper(substr($employee->unique_token, 0, 10)) }}</b></div>
                <b class="sm:text-end text-slate-900">{{ __('مهر و تایید اداره آموزش و پرورش') }}</b>
            </div>
        </div>
    @endif
</div>
@endsection
