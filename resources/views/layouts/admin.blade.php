@extends('layouts.app')

@section('title', __('پنل ادمین آموزش و پرورش'))
@section('brand_title', __('پنل ادمین آموزش و پرورش'))
@section('brand_subtitle', __('مدیریت ثبت‌نام کارمندان و صدور لینک آزمون'))

@section('sidebar')
    <nav class="space-y-1">
        <x-nav :href="route('admin.dashboard')" i="chart" :on="request()->routeIs('admin.dashboard')">{{ __('داشبورد و آمار کلی') }}</x-nav>
        <x-nav :href="route('admin.employees.index')" i="users" :on="request()->routeIs('admin.employees.*')">{{ __('ثبت و وضعیت کارمندان') }}</x-nav>
        <x-nav :href="route('admin.settings.index')" i="cog" :on="request()->routeIs('admin.settings.*')">{{ __('تنظیمات و بانک سوالات') }}</x-nav>
    </nav>
@endsection
