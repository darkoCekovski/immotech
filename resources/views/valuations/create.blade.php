@extends('layouts.app')
@section('title', __('app.valuation_title'))
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-orange-50 dark:from-slate-900 dark:to-slate-800 py-10">
<div class="max-w-3xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-orange-100 dark:bg-orange-900/30 rounded-2xl mb-4">
            <i class="fa-solid fa-calculator text-2xl text-orange-500"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">{{ __('app.valuation_title') }}</h1>
        <p class="text-slate-500 mt-2">{{ __('app.valuation_subtitle') }}</p>
    </div>
    <div class="card p-6 sm:p-8">
        @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-xl p-4 mb-6 flex items-center gap-3">
            <i class="fa-solid fa-check-circle text-xl"></i> {{ session('success') }}
        </div>
        @endif
        @livewire('valuation-form')
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
        @foreach([['fa-clock','Fast','Get results within 48 hours'],['fa-shield-halved','Confidential','Your data is fully protected'],['fa-star','Expert','Certified real estate professionals']] as [$icon,$title,$desc])
        <div class="card p-4 text-center">
            <i class="fa-solid {{ $icon }} text-2xl text-orange-400 mb-2"></i>
            <div class="font-semibold text-sm text-slate-900 dark:text-white">{{ $title }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $desc }}</div>
        </div>
        @endforeach
    </div>
</div>
</div>
@endsection
