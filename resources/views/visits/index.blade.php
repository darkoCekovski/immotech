@extends('layouts.app')
@section('title','My Visits')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">My Visits</h1>
    @forelse($visits as $visit)
    <div class="card p-4 mb-3 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-slate-200">
            <img src="{{ $visit->property->main_image }}" alt="" class="w-full h-full object-cover"/>
        </div>
        <div class="flex-1 min-w-0">
            <a href="{{ route('properties.show',$visit->property) }}" class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 truncate block">{{ $visit->property->title }}</a>
            <div class="text-sm text-slate-500">{{ $visit->scheduled_at->format('D, d M Y H:i') }}</div>
        </div>
        <span class="badge {{ $visit->status==='confirmed'?'badge-sale':($visit->status==='done'?'badge-rent':'badge-request') }}">{{ ucfirst($visit->status) }}</span>
    </div>
    @empty
    <div class="text-center py-16"><i class="fa-solid fa-calendar text-6xl text-slate-200 mb-4"></i><p class="text-slate-500">No visits scheduled</p></div>
    @endforelse
    <div class="mt-6">{{ $visits->links() }}</div>
</div>
@endsection
