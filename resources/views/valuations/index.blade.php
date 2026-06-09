@extends('layouts.app')
@section('title', 'My Valuations')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">My Valuations</h1>
        <a href="{{ route('valuations.create') }}" class="btn-primary"><i class="fa-solid fa-plus"></i> New Request</a>
    </div>
    @forelse($valuations as $val)
    <div class="card p-5 mb-4 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-calculator text-blue-500 text-xl"></i>
        </div>
        <div class="flex-1">
            <div class="font-semibold text-slate-900 dark:text-white">{{ $val->property_address }}</div>
            <div class="text-sm text-slate-500">{{ $val->city }} • {{ __("app.{$val->property_type}") }} • {{ number_format($val->surface_area) }} m²</div>
            <div class="text-xs text-slate-400 mt-1">Submitted {{ $val->created_at->diffForHumans() }}</div>
        </div>
        <div class="flex items-center gap-3">
            @if($val->status === 'completed' && $val->estimated_value)
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">{{ number_format($val->estimated_value) }} €</div>
                    <div class="text-xs text-slate-500">Estimated Value</div>
                </div>
            @endif
            <span class="badge {{ $val->status === 'completed' ? 'badge-sale' : ($val->status === 'in_review' ? 'badge-rent' : 'badge-request') }}">
                {{ ucfirst(str_replace('_',' ',$val->status)) }}
            </span>
        </div>
    </div>
    @empty
    <div class="text-center py-16">
        <i class="fa-solid fa-calculator text-6xl text-slate-200 mb-4"></i>
        <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">No valuation requests yet</h3>
        <a href="{{ route('valuations.create') }}" class="btn-primary">Request a Valuation</a>
    </div>
    @endforelse
    <div class="mt-6">{{ $valuations->links() }}</div>
</div>
@endsection
