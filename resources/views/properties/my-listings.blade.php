@extends('layouts.app')
@section('title', __('app.my_listings'))

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('app.my_listings') }}</h1>
            <a href="{{ route('properties.create') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> {{ __('app.new_listing') }}
            </a>
        </div>

        @forelse($properties as $property)
            <div class="card flex flex-col sm:flex-row gap-0 overflow-hidden mb-4 group hover:border-orange-200 dark:hover:border-orange-900 transition-all">

                {{-- Image --}}
                <a href="{{ route('properties.show', $property) }}"
                   class="w-full sm:w-40 h-36 sm:h-auto flex-shrink-0 block relative overflow-hidden">
                    @if(!empty($property->main_image))
                        <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"/>
                    @else
                        <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2 min-h-[140px]">
                            <i class="fa-solid fa-house text-3xl text-slate-300 dark:text-slate-600"></i>
                            <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                        </div>
                    @endif
                </a>

                {{-- Content --}}
                <div class="flex-1 p-4 flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="badge {{ $property->status === 'active' ? 'badge-sale' : 'badge-request' }} text-xs capitalize">
                        {{ $property->status }}
                    </span>
                            <span class="badge badge-rent text-xs">{{ __("app.{$property->listing_type}") }}</span>
                            @if($property->is_featured)
                                <span class="badge badge-new text-xs">⭐ Featured</span>
                            @endif
                        </div>
                        <a href="{{ route('properties.show', $property) }}"
                           class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors block truncate">
                            {{ $property->title }}
                        </a>
                        <div class="text-sm text-slate-500 dark:text-slate-400 mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                            <span>{{ $property->city }}</span>
                            <span class="text-slate-300 dark:text-slate-600">·</span>
                            <span class="font-medium text-orange-600">{{ $property->formatted_price }}</span>
                            <span class="text-slate-300 dark:text-slate-600">·</span>
                            <span>{{ $property->inquiries_count ?? 0 }} inquiries</span>
                            @if($property->views_count > 0)
                                <span class="text-slate-300 dark:text-slate-600">·</span>
                                <span>{{ number_format($property->views_count) }} views</span>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('properties.show', $property) }}"
                           class="btn-ghost text-xs p-2 rounded-lg" title="View">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('properties.edit', $property) }}"
                           class="btn-secondary text-xs px-3 py-1.5">
                            <i class="fa-solid fa-pencil"></i> {{ __('app.edit') }}
                        </a>
                        <form method="POST" action="{{ route('properties.destroy', $property) }}"
                              onsubmit="return confirm('Delete this listing?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="btn-ghost text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 text-xs p-2 rounded-lg"
                                    title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <div class="text-center py-16">
                <i class="fa-solid fa-house text-6xl text-slate-200 dark:text-slate-700 mb-4 block"></i>
                <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">No listings yet</h3>
                <p class="text-slate-500 mb-6">Create your first property listing to get started.</p>
                <a href="{{ route('properties.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> {{ __('app.new_listing') }}
                </a>
            </div>
        @endforelse

        <div class="mt-6">{{ $properties->links() }}</div>
    </div>
@endsection