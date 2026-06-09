@props(['property', 'layout' => 'grid'])

@php
    $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
    $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
    $hasImage = !empty($property->main_image);
@endphp

@if($layout === 'list')
    <a href="{{ route('properties.show', $property) }}"
       class="card flex gap-0 overflow-hidden group hover:border-orange-200 dark:hover:border-orange-900 transition-all">
        <div class="w-44 sm:w-52 lg:w-60 h-36 flex-shrink-0 relative overflow-hidden">
            @if($hasImage)
                <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                     loading="lazy"/>
            @else
                <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-1.5">
                    <i class="fa-solid fa-house text-3xl text-slate-300 dark:text-slate-600"></i>
                    <span class="text-xs text-slate-400">No photo</span>
                </div>
            @endif
            <span class="badge {{ $badgeClass }} absolute top-2 left-2 shadow-sm text-[10px]">{{ $badgeLabel }}</span>
        </div>
        <div class="flex-1 p-4 flex flex-col justify-between min-w-0">
            <div>
                <div class="text-xs text-slate-500 dark:text-slate-400 mb-1">
                    {{ $property->city }}@if($property->zip_code)
                        , {{ $property->zip_code }}
                    @endif
                </div>
                <h3 class="font-semibold text-slate-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors truncate text-sm sm:text-base">
                    {{ $property->title }}
                </h3>
            </div>
            <div class="mt-3">
                <div class="text-xl font-bold text-orange-600">
                    {{ $property->formatted_price }}
                    @if($property->is_rental)
                        <span class="text-sm font-normal text-slate-500">{{ __('app.per_month') }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap gap-3 mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    @if($property->bedrooms > 0)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed text-slate-400"></i> {{ $property->bedrooms }}</span>
                    @endif
                    @if($property->bathrooms > 0)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-shower text-slate-400"></i> {{ $property->bathrooms }}</span>
                    @endif
                    @if($property->surface_area)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand text-slate-400"></i> {{ number_format($property->surface_area) }} m²</span>
                    @endif
                </div>
            </div>
        </div>
    </a>

@else
    <div class="card overflow-hidden group flex flex-col hover:border-orange-200 dark:hover:border-orange-900 transition-all">

        {{-- Fixed height image container — prevents portrait images making cards taller --}}
        <div class="relative h-52 overflow-hidden flex-shrink-0">
            <a href="{{ route('properties.show', $property) }}" class="absolute inset-0 z-0 block">
                @if($hasImage)
                    <img src="{{ $property->main_image }}" alt="{{ $property->title }}"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                         loading="lazy"/>
                @else
                    <div class="w-full h-full bg-slate-100 dark:bg-slate-800 flex flex-col items-center justify-center gap-2">
                        <i class="fa-solid fa-house text-4xl text-slate-300 dark:text-slate-600"></i>
                        <span class="text-xs text-slate-400 dark:text-slate-500">No photo</span>
                    </div>
                @endif
            </a>

            <span class="badge {{ $badgeClass }} absolute top-3 left-3 shadow-sm z-10 pointer-events-none text-[10px]">{{ $badgeLabel }}</span>
            @if($property->is_featured)
                <span class="badge badge-new absolute top-3 right-12 shadow-sm z-10 pointer-events-none text-[10px]">⭐</span>
            @endif

            @auth
                <button type="button"
                        data-url="{{ route('properties.favorite', $property->id) }}"
                        data-favorited="{{ auth()->user()->hasFavorited($property) ? 'true' : 'false' }}"
                        onclick="event.stopPropagation(); toggleFav(this)"
                        class="fav-btn absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm flex items-center justify-center shadow-md hover:scale-110 transition-transform">
                    <i class="{{ auth()->user()->hasFavorited($property) ? 'fa-solid text-red-500' : 'fa-regular text-slate-400' }} fa-heart text-sm"></i>
                </button>
            @endauth

            @if($property->views_count > 100)
                <div class="absolute bottom-2 right-2 z-10 bg-black/60 text-white text-xs px-2 py-0.5 rounded-full pointer-events-none">
                    <i class="fa-solid fa-eye mr-1"></i>{{ number_format($property->views_count) }}
                </div>
            @endif
        </div>

        <a href="{{ route('properties.show', $property) }}" class="p-4 flex flex-col flex-1">
            <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1 mb-1">
                <i class="fa-solid fa-location-dot text-orange-400 text-[10px]"></i>
                {{ $property->city }}@if($property->zip_code)
                    , {{ $property->zip_code }}
                @endif
            </div>
            <h3 class="font-semibold text-slate-900 dark:text-white group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors text-sm leading-snug line-clamp-2 flex-1">
                {{ $property->title }}
            </h3>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                <div class="text-lg font-bold text-orange-600">
                    {{ $property->formatted_price }}
                    @if($property->is_rental)
                        <span class="text-xs font-normal text-slate-500">{{ __('app.per_month') }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2 mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                    @if($property->bedrooms > 0)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-bed"></i> {{ $property->bedrooms }}</span>
                    @endif
                    @if($property->surface_area)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-expand"></i> {{ number_format($property->surface_area) }}m²</span>
                    @endif
                    @if($property->floor_number !== null)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-layer-group"></i> Fl.{{ $property->floor_number }}</span>
                    @endif
                </div>
            </div>
        </a>
    </div>
@endif