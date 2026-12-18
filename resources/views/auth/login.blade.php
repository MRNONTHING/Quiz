@extends('layouts.app')

@section('title', __('ورود مدیران سامانه'))

@section('content')
<x-login :action="route('login.post')" :badge="__('سامانه آزمون الکترونیک')" :heading="__('ورود به پنل مدیریت')"
    :desc="__('لطفاً نام کاربری و رمز عبور خود را برای ورود به پنل مدیریت وارد نمایید.')"
    :btn="__('ورود به سامانه')" :points="[__('احراز هویت امن مدیران'), __('دسترسی بر اساس نقش کاربری')]">
    <x-slot:footer>
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.login') }}" class="text-sky-600 dark:text-sky-400 hover:underline">{{ __('ورود ادمین آموزش و پرورش') }}</a>
            <a href="{{ route('super.login') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ __('ورود سوپرادمین') }}</a>
        </div>
    </x-slot:footer>
</x-login>
@endsection
