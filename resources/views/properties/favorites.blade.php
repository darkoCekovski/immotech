@extends('layouts.app')
@section('title', __('app.favorites'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                <i class="fa-solid fa-heart text-red-500 mr-2"></i>{{ __('app.favorites') }}
            </h1>
            <span class="text-sm text-slate-500">{{ $properties->total() }} saved</span>
        </div>

        <ul class="space-y-4">
            @forelse($properties as $property)
                <li id="fav-card-{{ $property->id }}">
                    <div class="card flex gap-0 overflow-hidden group hover:border-orange-200 dark:hover:border-orange-900 transition-all">

                        {{-- Image --}}
                        <a href="{{ route('properties.show', $property) }}"
                           class="w-48 sm:w-56 lg:w-72 flex-shrink-0 relative block overflow-hidden">
                            @if(!empty($property->main_image))
                                <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy"/>
                            @else
                                <div class="w-full h-full min-h-[150px] bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2">
                                    <i class="fa-solid fa-house text-4xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                                </div>
                            @endif
                            @php
                                $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
                                $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
                            @endphp
                            <span class="badge {{ $badgeClass }} absolute top-2 left-2 shadow-sm">{{ $badgeLabel }}</span>
                        </a>

                        {{-- Content --}}
                        <div class="flex-1 p-4 sm:p-5 flex flex-col justify-between min-w-0">
                            <div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1 mb-1">
                                    <i class="fa-solid fa-location-dot text-orange-400"></i>
                                    {{ $property->city }}@if($property->zip_code), {{ $property->zip_code }}@endif
                                </div>
                                <a href="{{ route('properties.show', $property) }}"
                                   class="font-semibold text-slate-900 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors block truncate text-base">
                                    {{ $property->title }}
                                </a>
                                <div class="flex flex-wrap gap-3 mt-2 text-xs text-slate-500 dark:text-slate-400">
                                    @if($property->bedrooms > 0)
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed text-slate-400"></i> {{ $property->bedrooms }} bed</span>
                                    @endif
                                    @if($property->bathrooms > 0)
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-shower text-slate-400"></i> {{ $property->bathrooms }} bath</span>
                                    @endif
                                    @if($property->surface_area)
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand text-slate-400"></i> {{ number_format($property->surface_area) }} m²</span>
                                    @endif
                                    @if($property->floor_number !== null)
                                        <span class="flex items-center gap-1"><i class="fa-solid fa-layer-group text-slate-400"></i> Floor {{ $property->floor_number }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-100 dark:border-slate-700">
                                <div>
                                    <div class="text-xl font-bold text-orange-600">
                                        {{ $property->formatted_price }}
                                        @if($property->is_rental)
                                            <span class="text-sm font-normal text-slate-500">{{ __('app.per_month') }}</span>
                                        @endif
                                    </div>
                                    @if($property->price_negotiable)
                                        <div class="text-xs text-green-600 font-medium">{{ __('app.negotiable') }}</div>
                                    @endif
                                </div>
                                <button
                                        type="button"
                                        data-url="{{ route('properties.favorite', $property->id) }}"
                                        data-card-id="{{ $property->id }}"
                                        onclick="removeFav(this)"
                                        class="flex items-center gap-2 px-4 py-2 rounded-lg border border-red-200 dark:border-red-800 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 text-sm font-medium transition-colors">
                                    <i class="fa-solid fa-heart-crack"></i>
                                    <span class="hidden sm:inline">Remove</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </li>

            @empty
                <li class="text-center py-20">
                    <i class="fa-regular fa-heart text-7xl text-slate-200 dark:text-slate-700 mb-5 block"></i>
                    <h3 class="text-xl font-semibold text-slate-600 dark:text-slate-400 mb-2">No saved properties yet</h3>
                    <p class="text-slate-500 mb-6">Click the heart icon on any property to save it here.</p>
                    <a href="{{ route('properties.index') }}" class="btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> Browse Properties
                    </a>
                </li>
            @endforelse
        </ul>

        <div class="mt-8">
            {{ $properties->withQueryString()->links() }}
        </div>
    </div>

    <script>
        async function removeFav(btn) {
            const url    = btn.dataset.url;
            const cardId = btn.dataset.cardId;
            const csrf   = document.querySelector('meta[name="csrf-token"]').content;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                });
                if (!resp.ok) throw new Error();
                const data = await resp.json();
                if (!data.favorited) {
                    const card = document.getElementById('fav-card-' + cardId);
                    card.style.transition = 'opacity 0.3s, transform 0.3s';
                    card.style.opacity = '0';
                    card.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        card.remove();
                        if (!document.querySelector('[id^="fav-card-"]')) window.location.reload();
                    }, 300);
                }
            } catch {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-heart-crack"></i><span class="hidden sm:inline ml-2">Remove</span>';
            }
        }
    </script>
@endsection