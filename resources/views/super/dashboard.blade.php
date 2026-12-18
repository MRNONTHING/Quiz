@extends('layouts.super')

@section('content')
@php
    $questionCount = $settings['question_count'] ?? \App\Models\Settings::where('key', 'question_count')->value('value') ?? 10;
    $passingPercentage = $settings['passing_percentage'] ?? \App\Models\Settings::where('key', 'passing_percentage')->value('value') ?? 50;
    $maxLinkUses = $settings['max_link_uses'] ?? \App\Models\Settings::where('key', 'max_link_uses')->value('value') ?? 2;
    $quizDuration = $settings['quiz_timer'] ?? \App\Models\Settings::where('key', 'quiz_timer')->value('value') ?? 15;
    $eduAdmins = $admins ?? \App\Models\User::where('role', 'admin')->latest()->get();
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat :label="__('تعداد سوالات هر آزمون')" i="question" :d="75">{{ $questionCount }}</x-stat>
        <x-stat :label="__('حداقل درصد قبولی')" i="ok" c="emerald" :d="150">{{ $passingPercentage }}%</x-stat>
        <x-stat :label="__('سقف استفاده از لینک')" i="link" c="amber" :d="225">{{ $maxLinkUses }}</x-stat>
        <x-stat :label="__('ادمین‌های آموزش و پرورش')" i="team" c="indigo" :d="300">{{ $eduAdmins->count() }}</x-stat>
    </div>

    <div class="grid lg:grid-cols-2 gap-5">
        <x-settings-form id="settings" :action="route('super.settings.update')" :q="$questionCount" :p="$passingPercentage" :m="$maxLinkUses" :t="$quizDuration" />
        <x-upload-form id="questions" :action="route('super.questions.upload')" />
    </div>

    <x-card id="admins" :title="__('تعریف حساب کاربری ادمین آموزش و پرورش')" :sub="__('ایجاد دسترسی مدیریت برای کارشناسان و مدیران ادارات')" i="userplus" c="indigo">
        <form method="POST" action="{{ route('super.admins.store') }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                <x-field :label="__('نام و نام خانوادگی')" name="name" value="{{ old('name') }}" required />
                <x-field :label="__('نام کاربری')" name="username" value="{{ old('username') }}" required dir="ltr" />
                <x-field :label="__('ایمیل')" type="email" name="email" value="{{ old('email') }}" required dir="ltr" class="font-mono" />
                <x-field :label="__('رمز عبور')" type="password" name="password" required dir="ltr" />
                <x-field :label="__('تکرار رمز عبور')" type="password" name="password_confirmation" required dir="ltr" />
            </div>
            <div class="flex justify-end"><button type="submit" class="btn btn-p"><x-icon i="plus" />{{ __('ایجاد ادمین جدید') }}</button></div>
        </form>
    </x-card>

    <x-card id="admin-list" :title="__('لیست ادمین‌های آموزش و پرورش')" :sub="__('حساب‌های دارای دسترسی ثبت و مدیریت کارمندان')" i="team" c="emerald">
        <x-slot:actions>
            <div class="relative w-full sm:w-60">
                <x-icon i="search" class="absolute start-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" />
                <input type="text" id="adminSearch" oninput="filterAdmins()" placeholder="{{ __('جستجو نام، نام کاربری یا ایمیل...') }}" class="inp !h-9 ps-9 text-xs">
            </div>
        </x-slot:actions>

        <div class="overflow-x-auto rounded-xl border border-slate-200/80 dark:border-slate-800">
            <table class="tbl">
                <thead><tr><th>{{ __('نام') }}</th><th>{{ __('نام کاربری') }}</th><th>{{ __('ایمیل') }}</th><th>{{ __('تاریخ ایجاد') }}</th></tr></thead>
                <tbody>
                    @forelse ($eduAdmins as $admin)
                        <tr class="admin-row" data-search="{{ mb_strtolower($admin->name . ' ' . $admin->username . ' ' . $admin->email) }}">
                            <td class="font-bold !text-slate-900 dark:!text-white">
                                <span class="inline-flex items-center gap-2.5">
                                    <b class="w-7 h-7 rounded-lg flex items-center justify-center text-xs bg-emerald-50 dark:bg-emerald-950/70 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/60">{{ mb_substr($admin->name, 0, 1) }}</b>{{ $admin->name }}
                                </span>
                            </td>
                            <td class="font-mono text-xs">{{ $admin->username }}</td>
                            <td class="font-mono text-xs">{{ $admin->email }}</td>
                            <td class="font-mono text-xs !text-slate-500 dark:!text-slate-400">{{ $admin->created_at?->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center !text-slate-400">{{ __('هیچ ادمین آموزش و پرورشی ثبت نشده است.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

@push('scripts')
<script>
    function filterAdmins() {
        const q = (document.getElementById('adminSearch').value || '').trim().toLowerCase();
        document.querySelectorAll('.admin-row').forEach(row => {
            row.style.display = (!q || row.dataset.search.includes(q)) ? '' : 'none';
        });
    }
</script>
@endpush
@endsection
