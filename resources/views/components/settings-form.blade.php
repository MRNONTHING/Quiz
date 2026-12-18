@props(['action', 'q', 'p', 'm', 't' => 15, 'v' => '', 'limits' => false])
@php
    $videoUrl = $v ?: (\App\Models\Settings::getVal('tutorial_video_url', '') ?? '');
@endphp
<x-card :title="__('تنظیمات عمومی آزمون')" :sub="__('تعداد سوالات، نمره قبولی، زمان و محدودیت لینک')" i="sliders" {{ $attributes }}>
    <form method="POST" action="{{ $action }}" class="space-y-3.5">
        @csrf
        <x-field :label="__('تعداد سوالات هر آزمون')" type="number" name="question_count" min="1" :max="$limits ? 500 : null" :value="$q" required dir="ltr" class="font-mono" />
        <x-field :label="__('حداقل درصد نمره قبولی')" type="number" name="passing_percentage" min="1" max="100" :value="$p" required dir="ltr" class="font-mono" />
        <x-field :label="__('مدت زمان هر آزمون (دقیقه)')" type="number" name="quiz_timer" min="1" :max="$limits ? 300 : null" :value="$t" required dir="ltr" class="font-mono" />
        <x-field :label="__('حداکثر دفعات مجاز استفاده از لینک')" type="number" name="max_link_uses" min="1" :max="$limits ? 20 : null" :value="$m" required dir="ltr" class="font-mono" />
        <x-field :label="__('لینک ویدیو آموزشی قبل از آزمون (اختیاری)')" type="url" name="tutorial_video_url" :value="$videoUrl" placeholder="https://example.com/video.mp4" dir="ltr" class="font-mono text-xs" />
        <button type="submit" class="btn btn-p"><x-icon i="check" />{{ __('ذخیره تنظیمات') }}</button>
    </form>
</x-card>
