@extends('layouts.app')

@section('title', __('پنل مدیریت کل (سوپرادمین)'))
@section('brand_title', __('پنل مدیریت کل سامانه'))
@section('brand_subtitle', __('تنظیمات آزمون، بانک سوالات و مدیریت ادمین‌ها'))

@section('sidebar')
    <nav class="space-y-1">
        <x-nav :href="route('super.dashboard')" i="chart" :on="request()->routeIs('super.dashboard')">{{ __('داشبورد و آمار کلی') }}</x-nav>
        <x-nav href="{{ route('super.dashboard') }}#settings" i="sliders">{{ __('تنظیمات عمومی آزمون') }}</x-nav>
        <x-nav href="{{ route('super.dashboard') }}#questions" i="upload">{{ __('بانک سوالات') }}</x-nav>
        <x-nav href="{{ route('super.dashboard') }}#admins" i="userplus">{{ __('تعریف ادمین جدید') }}</x-nav>
        <x-nav href="{{ route('super.dashboard') }}#admin-list" i="team">{{ __('لیست ادمین‌ها') }}</x-nav>
    </nav>
@endsection
