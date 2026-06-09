@extends('layouts.app')
@section('title','Inquiries')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Inquiries</h1>
    @forelse($inquiries as $inquiry)
    <div class="card p-4 mb-3 {{ $inquiry->is_read ? '' : 'border-orange-200 dark:border-orange-800 bg-orange-50/30 dark:bg-orange-900/10' }}">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="font-medium text-slate-900 dark:text-white">{{ $inquiry->sender_name }}</div>
                <div class="text-xs text-slate-500 mb-2">{{ $inquiry->sender_email }} • {{ $inquiry->created_at->diffForHumans() }}</div>
                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $inquiry->message }}</p>
                <a href="{{ route('properties.show',$inquiry->property) }}" class="text-xs text-orange-600 hover:underline mt-1 block">Re: {{ $inquiry->property->title }}</a>
            </div>
            @if(!$inquiry->is_read)<span class="badge badge-new text-xs flex-shrink-0">New</span>@endif
        </div>
    </div>
    @empty
    <div class="text-center py-16"><i class="fa-solid fa-envelope text-6xl text-slate-200 mb-4"></i><p class="text-slate-500">No inquiries yet</p></div>
    @endforelse
    <div class="mt-6">{{ $inquiries->links() }}</div>
</div>
@endsection
