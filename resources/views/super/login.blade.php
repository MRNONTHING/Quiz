@extends('layouts.app')

@section('title', __('ورود مدیر کل (سوپرادمین)'))
@section('brand_title', __('بخش مدیریت کل سیستم'))
@section('brand_subtitle', __('مرکز پیکربندی و نظارت سامانه آزمون'))

@section('content')
<x-login
    :action="route('super.login.post')"
    grad="from-indigo-600 via-indigo-700 to-slate-900"
    :badge="__('بخش مدیریت کل سیستم')"
    :heading="__('ورود مدیر کل')"
    :ulabel="__('نام کاربری سوپرادمین')"
    :desc="__('امکانات دسترسی این بخش:')"
    :points="[
        __('مدیریت تنظیمات آزمون'),
        __('بارگذاری بانک سوالات استاندارد (JSON)'),
        __('تعریف ادمین‌های آموزش و پرورش'),
    ]"
    :btn="__('ورود به پنل مدیریت کل')"
/>
@endsection
