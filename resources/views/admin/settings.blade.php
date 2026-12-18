@extends('layouts.admin')

@section('content')
@php
    $quizDuration = $quizDuration ?? \App\Models\Settings::where('key', 'quiz_timer')->value('value') ?? 15;
@endphp
<div class="grid lg:grid-cols-2 gap-5">
    <x-settings-form :action="route('admin.settings.update')" :q="$questionCount" :p="$passingPercentage" :m="$maxLinkUses" :t="$quizDuration" limits />
    <x-upload-form :action="route('admin.questions.upload')" />
</div>
@endsection
