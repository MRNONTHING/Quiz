@extends('layouts.app')

@section('title', __('ورود ادمین آموزش و پرورش'))
@section('brand_title', __('سامانه آموزش و پرورش'))
@section('brand_subtitle', __('پنجره واحد ثبت کارمندان و صدور لینک آزمون'))

@section('content')
<x-login
    :action="route('admin.login.post')"
    :badge="__('سامانه آموزش و پرورش')"
    :heading="__('ورود ادمین آموزش و پرورش')"
    :desc="__('امکانات دسترسی این بخش')"
    :points="[
        __('ثبت مشخصات کارکنان'),
        __('صدور لینک اختصاصی آزمون آنلاین'),
        __('پیگیری وضعیت قبولی داوطلبان'),
    ]"
    :btn="__('ورود به پنل ادمین')"
/>
@endsection

