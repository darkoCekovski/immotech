@extends('layouts.app')
@section('title', __('app.dashboard'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('app.dashboard') }}</h1>
                <p class="text-slate-500 text-sm mt-1">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
            @if(auth()->user()->canManageListings())
                <a href="{{ route('properties.create') }}" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> {{ __('app.new_listing') }}
                </a>
            @endif
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach([
                ['fa-house',    'My Listings',      count($myProperties),                    'orange'],
                ['fa-envelope', 'Unread Messages',   $unreadInquiries,                        'blue'],
                ['fa-calendar', 'Upcoming Visits',   $upcomingVisits->count(),                'green'],
                ['fa-heart',    'Saved Properties',  auth()->user()->favorites()->count(),    'red'],
            ] as [$icon, $label, $value, $color])
                <div class="card p-4 text-center">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl
                        bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 mb-2">
                        <i class="fa-solid {{ $icon }} text-{{ $color }}-500"></i>
                    </div>
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $value }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $label }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">

            {{-- My Listings --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">{{ __('app.my_listings') }}</h2>
                    <a href="{{ route('properties.my-listings') }}" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                @forelse($myProperties as $property)
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">

                        {{-- Thumbnail with placeholder --}}
                        <a href="{{ route('properties.show', $property) }}"
                           class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 block">
                            @if(!empty($property->main_image))
                                <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                                     class="w-full h-full object-cover"/>
                            @else
                                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                    <i class="fa-solid fa-house text-xl text-slate-300 dark:text-slate-600"></i>
                                </div>
                            @endif
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('properties.show', $property) }}"
                               class="text-sm font-medium text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors truncate block">
                                {{ $property->title }}
                            </a>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $property->formatted_price }}
                                &nbsp;·&nbsp;
                                <span class="capitalize">{{ $property->status }}</span>
                            </div>
                        </div>

                        <a href="{{ route('properties.edit', $property) }}"
                           class="btn-ghost p-1.5 rounded-lg text-xs flex-shrink-0">
                            <i class="fa-solid fa-pencil text-slate-400 hover:text-orange-500"></i>
                        </a>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <i class="fa-solid fa-house text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No listings yet.</p>
                        <a href="{{ route('properties.create') }}" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Create one →
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Upcoming Visits --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">Upcoming Visits</h2>
                    <a href="{{ route('visits.index') }}" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                @forelse($upcomingVisits as $visit)
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar text-orange-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-900 dark:text-white truncate">
                                {{ $visit->property->title }}
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $visit->scheduled_at->format('D, d M Y H:i') }}
                            </div>
                        </div>
                        <span class="badge {{ $visit->status === 'confirmed' ? 'badge-sale' : 'badge-request' }} text-xs flex-shrink-0 capitalize">
                    {{ $visit->status }}
                </span>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <i class="fa-solid fa-calendar text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No upcoming visits.</p>
                    </div>
                @endforelse
            </div>

            {{-- My Valuations --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">My Valuations</h2>
                    <a href="{{ route('valuations.index') }}" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                @forelse($myValuations as $val)
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calculator text-blue-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-900 dark:text-white truncate">
                                {{ $val->property_address }}
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $val->city }} &nbsp;·&nbsp; <span class="capitalize">{{ $val->status }}</span>
                            </div>
                        </div>
                        @if($val->status === 'completed')
                            <span class="badge badge-sale text-xs flex-shrink-0">Done</span>
                        @else
                            <span class="badge badge-request text-xs flex-shrink-0 capitalize">{{ $val->status }}</span>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-6">
                        <i class="fa-solid fa-calculator text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No valuations yet.</p>
                        <a href="{{ route('valuations.create') }}" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Request one →
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Saved Properties --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">{{ __('app.favorites') }}</h2>
                    <a href="{{ route('favorites') }}" class="text-sm text-orange-600 hover:underline">View all</a>
                </div>
                @forelse($savedProperties as $property)
                    <div class="flex items-center gap-3 py-3 border-b border-slate-100 dark:border-slate-700 last:border-0">

                        {{-- Thumbnail with placeholder --}}
                        <a href="{{ route('properties.show', $property) }}"
                           class="w-14 h-10 rounded-lg overflow-hidden flex-shrink-0 block">
                            @if(!empty($property->main_image))
                                <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                                     class="w-full h-full object-cover"/>
                            @else
                                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                    <i class="fa-solid fa-house text-base text-slate-300 dark:text-slate-600"></i>
                                </div>
                            @endif
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('properties.show', $property) }}"
                               class="text-sm font-medium text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors truncate block">
                                {{ $property->title }}
                            </a>
                            <div class="text-xs font-semibold text-orange-600 mt-0.5">
                                {{ $property->formatted_price }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <i class="fa-regular fa-heart text-3xl text-slate-200 dark:text-slate-700 mb-2 block"></i>
                        <p class="text-sm text-slate-500">No saved properties.</p>
                        <a href="{{ route('properties.index') }}" class="text-sm text-orange-600 hover:underline mt-1 inline-block">
                            Browse properties →
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection