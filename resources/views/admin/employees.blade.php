@extends('layouts.admin')

@section('content')
<div class="space-y-5">
    <x-card :title="__('ثبت کارمند جدید و صدور لینک آزمون')" :sub="__('اطلاعات کارمند را وارد کرده و لینک اختصاصی آزمون را ایجاد کنید')" i="userplus">
        <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                <x-field :label="__('نام')" name="first_name" value="{{ old('first_name') }}" required />
                <x-field :label="__('نام خانوادگی')" name="last_name" value="{{ old('last_name') }}" required />
                <x-field :label="__('سن')" type="number" name="age" min="18" max="80" value="{{ old('age') }}" required dir="ltr" class="font-mono" />
                <x-field :label="__('کد ملی (۱۰ رقمی)')" name="national_code" maxlength="10" value="{{ old('national_code') }}" required dir="ltr" class="font-mono" />
                <x-field :label="__('ایمیل')" type="email" name="email" value="{{ old('email') }}" required dir="ltr" class="font-mono" />
            </div>
            <div class="flex justify-end"><button type="submit" class="btn btn-p"><x-icon i="plus" />{{ __('ثبت کارمند و تولید لینک اختصاصی') }}</button></div>
        </form>
    </x-card>

    <x-card :title="__('لیست کارمندان ثبت‌شده و وضعیت آزمون')" :sub="__('جستجو، فیلتر وضعیت و مدیریت لینک‌های آزمون')" i="list" c="indigo">
        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-56">
                    <x-icon i="search" class="absolute start-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" />
                    <input type="text" id="employeeSearch" oninput="filterEmployees()" placeholder="{{ __('جستجو نام، کد ملی یا ایمیل...') }}" class="inp !h-9 ps-9 text-xs">
                </div>
                <select id="statusFilter" onchange="filterEmployees()" class="inp !h-9 !w-auto text-xs font-semibold cursor-pointer">
                    <option value="all">{{ __('همه وضعیت‌ها') }}</option>
                    <option value="pass">{{ __('قبول') }}</option>
                    <option value="pending">{{ __('در انتظار آزمون') }}</option>
                    <option value="fail">{{ __('مردود') }}</option>
                </select>
            </div>
        </x-slot:actions>

        <div class="overflow-x-auto rounded-xl border border-slate-200/80 dark:border-slate-800">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>{{ __('نام و نام خانوادگی') }}</th><th>{{ __('کد ملی') }}</th><th>{{ __('سن') }}</th><th>{{ __('ایمیل') }}</th>
                        <th class="text-center">{{ __('دفعات') }}</th><th class="text-center">{{ __('نمره') }}</th><th class="text-center">{{ __('وضعیت') }}</th><th class="text-center">{{ __('عملیات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $emp)
                        @php $rowStatus = $emp->completed_at === null ? 'pending' : ($emp->is_passed ? 'pass' : 'fail'); @endphp
                        <tr class="employee-row" data-status="{{ $rowStatus }}"
                            data-search="{{ mb_strtolower($emp->first_name . ' ' . $emp->last_name . ' ' . $emp->national_code . ' ' . $emp->email) }}">
                            <td class="font-bold !text-slate-900 dark:!text-white">{{ $emp->first_name }} {{ $emp->last_name }}</td>
                            <td class="font-mono text-xs">{{ $emp->national_code }}</td>
                            <td>{{ $emp->age }}</td>
                            <td class="font-mono text-xs">{{ $emp->email }}</td>
                            <td class="text-center"><span class="inline-block min-w-7 px-2 py-0.5 rounded-lg text-xs font-bold bg-slate-100 dark:bg-slate-800">{{ $emp->attemps_used ?? $emp->attempts_used ?? 0 }}</span></td>
                            <td class="text-center font-extrabold !text-slate-900 dark:!text-white">{{ $emp->score !== null ? $emp->score . '%' : '-' }}</td>
                            <td class="text-center">
                                @if ($emp->completed_at === null)
                                    <x-badge c="amber">{{ __('در انتظار آزمون') }}</x-badge>
                                @elseif ($emp->is_passed)
                                    <x-badge c="emerald">{{ __('قبول') }}</x-badge>
                                @else
                                    <x-badge c="rose">{{ __('مردود') }}</x-badge>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" onclick="copyQuizLink('{{ url('/quiz/' . $emp->unique_token) }}', this)" class="btn btn-s btn-sm"><x-icon i="copy" s="w-4 h-4" /><span>{{ __('کپی لینک') }}</span></button>
                                    <form action="{{ route('admin.employees.destroy', $emp->id) }}" method="POST" class="m-0"
                                        onsubmit="return confirm({{ json_encode(__('آیا از حذف :name مطمئن هستید؟', ['name' => $emp->first_name . ' ' . $emp->last_name])) }});">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-d btn-sm"><x-icon i="trash" s="w-4 h-4" /><span>{{ __('حذف') }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center !text-slate-400">{{ __('هنوز کارمندی ثبت نشده است.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

@push('scripts')
<script>
    function copyQuizLink(link, btn) {
        navigator.clipboard.writeText(link).then(() => {
            const span = btn.querySelector('span');
            const orig = span.innerText;
            span.innerText = @json(__('کپی شد!'));
            btn.classList.add('!bg-emerald-600');
            setTimeout(() => { span.innerText = orig; btn.classList.remove('!bg-emerald-600'); }, 2000);
        });
    }
    function filterEmployees() {
        const q = (document.getElementById('employeeSearch').value || '').trim().toLowerCase();
        const st = document.getElementById('statusFilter').value;
        document.querySelectorAll('.employee-row').forEach(row => {
            row.style.display = ((!q || row.dataset.search.includes(q)) && (st === 'all' || row.dataset.status === st)) ? '' : 'none';
        });
    }
</script>
@endpush
@endsection
