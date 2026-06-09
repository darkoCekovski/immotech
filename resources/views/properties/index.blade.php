@extends('layouts.app')
@section('title', __('app.all_properties'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-900 dark:text-white font-medium">{{ __('app.all_properties') }}</span>
        </nav>

        <div class="lg:grid lg:grid-cols-[280px_1fr] lg:gap-6">

            {{-- ── DESKTOP SIDEBAR ──────────────────────────────── --}}
            <aside class="hidden lg:block">
                <div class="card p-5 sticky top-20">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-slate-900 dark:text-white">{{ __('app.filters') }}</h3>
                        <a href="{{ route('properties.index') }}"
                           class="text-xs text-orange-600 hover:underline">Clear all</a>
                    </div>

                    <form action="{{ route('properties.index') }}" method="GET" class="space-y-5">

                        {{-- Listing Type --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                Type
                            </label>
                            <div class="space-y-1.5">
                                @foreach(['sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), 'purchase_request' => __('app.purchase_requests')] as $val => $label)
                                    <label class="flex items-center gap-2.5 cursor-pointer group">
                                        <input type="radio" name="listing_type" value="{{ $val }}"
                                               {{ request('listing_type') === $val ? 'checked' : '' }}
                                               class="w-4 h-4 text-orange-500 focus:ring-orange-400"/>
                                        <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-orange-600">
                                    {{ $label }}
                                </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Property Type --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.property_type') }}
                            </label>
                            <div class="relative">
                                <select name="property_type" class="select-field pr-8">
                                    <option value="">{{ __('app.all_types') }}</option>
                                    @foreach(config('immo.property_types') as $t)
                                        <option value="{{ $t }}" {{ request('property_type') === $t ? 'selected' : '' }}>
                                            {{ __("app.$t") }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>

                        {{-- Country --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                Country
                            </label>
                            <div class="relative">
                                <select name="country" class="select-field pr-8">
                                    <option value="">All Countries</option>
                                    @foreach(config('immo.balkan_countries') as $key => $label)
                                        <option value="{{ $key }}" {{ request('country') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                            </div>
                        </div>

                        {{-- City --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.city') }}
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-location-dot absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                                <input type="text" name="city" value="{{ request('city') }}"
                                       placeholder="{{ __('app.city') }}..."
                                       class="input-field pl-9"/>
                            </div>
                        </div>

                        {{-- Price Range --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.price') }}
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                       placeholder="{{ __('app.min_price') }}"
                                       class="input-field text-xs"/>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                       placeholder="{{ __('app.max_price') }}"
                                       class="input-field text-xs"/>
                            </div>
                        </div>

                        {{-- Bedrooms --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.bedrooms') }}
                            </label>
                            <div class="flex gap-1.5">
                                @foreach([0, 1, 2, 3, 4] as $n)
                                    <a href="{{ request()->fullUrlWithQuery(['bedrooms' => $n]) }}"
                                       class="flex-1 text-center py-1.5 rounded-lg border text-sm transition-colors
                                      {{ request('bedrooms') == $n
                                          ? 'bg-orange-500 border-orange-500 text-white'
                                          : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:border-orange-300' }}">
                                        {{ $n === 4 ? '4+' : $n }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Surface --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.surface') }} (m²)
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_surface" value="{{ request('min_surface') }}"
                                       placeholder="{{ __('app.min_surface') }}"
                                       class="input-field text-xs"/>
                                <input type="number" name="max_surface" value="{{ request('max_surface') }}"
                                       placeholder="{{ __('app.max_surface') }}"
                                       class="input-field text-xs"/>
                            </div>
                        </div>

                        {{-- Energy Class --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
                                {{ __('app.energy_class') }}
                            </label>
                            <div class="flex gap-1.5 flex-wrap">
                                @foreach(['A','B','C','D','E','F','G'] as $class)
                                    @php
                                        $colors = ['A'=>'bg-green-500','B'=>'bg-lime-500','C'=>'bg-yellow-400','D'=>'bg-amber-500','E'=>'bg-orange-500','F'=>'bg-red-500','G'=>'bg-red-700'];
                                    @endphp
                                    <a href="{{ request()->fullUrlWithQuery(['energy_class' => $class]) }}"
                                       class="w-7 h-7 rounded text-white text-xs font-bold flex items-center justify-center transition-opacity
                                      {{ $colors[$class] }}
                                      {{ request('energy_class') === $class ? 'ring-2 ring-offset-1 ring-slate-800 dark:ring-slate-200 opacity-100' : 'opacity-60 hover:opacity-100' }}">
                                        {{ $class }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn-primary w-full py-3">
                            <i class="fa-solid fa-magnifying-glass"></i> {{ __('app.filter') }}
                        </button>

                    </form>
                </div>
            </aside>

            {{-- ── MAIN CONTENT ─────────────────────────────────── --}}
            <div>

                {{-- Top bar: mobile filter toggle + results count + layout/sort --}}
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div class="flex items-center gap-3">
                        <button x-data @click="$dispatch('open-filters')"
                                class="lg:hidden btn-secondary text-sm gap-2">
                            <i class="fa-solid fa-sliders"></i> {{ __('app.filters') }}
                            @if(request()->hasAny(['listing_type','property_type','country','city','min_price','max_price','bedrooms']))
                                <span class="bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">!</span>
                            @endif
                        </button>
                        <span class="text-sm text-slate-500">
                        {{ str_replace(':count', $properties->total(), __('app.results_found')) }}
                    </span>
                    </div>
                    <div class="flex items-center gap-2">
                        {{-- Layout toggle --}}
                        <div class="flex items-center border border-slate-300 dark:border-slate-600 rounded-lg overflow-hidden">
                            <a href="{{ request()->fullUrlWithQuery(['layout' => 'grid']) }}"
                               class="p-2 {{ request('layout', 'grid') === 'grid' ? 'bg-orange-500 text-white' : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                                <i class="fa-solid fa-grid-2 text-sm"></i>
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['layout' => 'list']) }}"
                               class="p-2 {{ request('layout') === 'list' ? 'bg-orange-500 text-white' : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                                <i class="fa-solid fa-list text-sm"></i>
                            </a>
                        </div>
                        {{-- Sort --}}
                        <div class="relative">
                            <select onchange="window.location=this.value" class="select-field text-xs pr-8 py-2">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}"    {{ request('sort', 'newest') === 'newest'    ? 'selected' : '' }}>{{ __('app.newest') }}</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>{{ __('app.price_asc') }}</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}"{{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('app.price_desc') }}</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'surface_asc']) }}"{{ request('sort') === 'surface_asc'? 'selected' : '' }}>{{ __('app.surface_asc') }}</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                {{-- Active filter chips --}}
                @php
                    $activeFilters = array_filter(
                        request()->only(['listing_type','property_type','country','city','min_price','max_price','bedrooms','energy_class'])
                    );
                @endphp
                @if($activeFilters)
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($activeFilters as $key => $value)
                            @php
                                $displayValue = match($key) {
                                    'country'       => config('immo.balkan_countries')[$value] ?? $value,
                                    'listing_type'  => match($value) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') },
                                    'property_type' => __("app.$value"),
                                    default         => $value,
                                };
                                $displayKey = match($key) {
                                    'listing_type'  => 'Type',
                                    'property_type' => 'Property',
                                    'country'       => 'Country',
                                    'city'          => 'City',
                                    'min_price'     => 'Min price',
                                    'max_price'     => 'Max price',
                                    'bedrooms'      => 'Bedrooms',
                                    'energy_class'  => 'Energy',
                                    default         => ucfirst(str_replace('_', ' ', $key)),
                                };
                            @endphp
                            <div class="flex items-center gap-1 px-3 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300 rounded-full text-xs font-medium">
                                <span>{{ $displayKey }}: {{ $displayValue }}</span>
                                <a href="{{ request()->fullUrlWithQuery([$key => null]) }}"
                                   class="ml-1 hover:text-orange-900 dark:hover:text-orange-100">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            </div>
                        @endforeach
                        <a href="{{ route('properties.index') }}"
                           class="flex items-center gap-1 px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-full text-xs font-medium hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            <i class="fa-solid fa-xmark"></i> Clear all
                        </a>
                    </div>
                @endif

                {{-- Property Grid / List --}}
                @if($properties->isEmpty())
                    <div class="text-center py-16">
                        <i class="fa-solid fa-house-circle-xmark text-5xl text-slate-300 dark:text-slate-700 mb-4 block"></i>
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">{{ __('app.no_results') }}</h3>
                        <p class="text-sm text-slate-500 mb-6">Try adjusting your filters</p>
                        <a href="{{ route('properties.index') }}" class="btn-primary">Clear filters</a>
                    </div>
                @elseif(request('layout') === 'list')
                    <div class="space-y-3">
                        @foreach($properties as $property)
                            <x-property-card :property="$property" layout="list"/>
                        @endforeach
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach($properties as $property)
                            <x-property-card :property="$property"/>
                        @endforeach
                    </div>
                @endif

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $properties->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ── MOBILE FILTER DRAWER ──────────────────────────────────── --}}
    <div x-data="{ open: false }" @open-filters.window="open = true" class="lg:hidden">
        <div x-show="open" class="fixed inset-0 bg-black/50 z-40" @click="open=false"></div>
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed top-0 right-0 bottom-0 w-80 max-w-full bg-white dark:bg-slate-900 z-50 overflow-y-auto shadow-2xl">

            <div class="flex items-center justify-between p-5 border-b border-slate-200 dark:border-slate-700">
                <h3 class="font-bold text-lg text-slate-900 dark:text-white">{{ __('app.filters') }}</h3>
                <button @click="open=false" class="btn-ghost p-2 rounded-full">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('properties.index') }}" method="GET" class="p-5 space-y-5" @submit="open=false">

                {{-- Type --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Type</label>
                    <div class="space-y-2">
                        @foreach(['sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), 'purchase_request' => __('app.purchase_requests')] as $val => $label)
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="radio" name="listing_type" value="{{ $val }}"
                                       {{ request('listing_type') === $val ? 'checked' : '' }}
                                       class="w-4 h-4 text-orange-500"/>
                                <span class="text-sm text-slate-700 dark:text-slate-300">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Property Type --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ __('app.property_type') }}</label>
                    <select name="property_type" class="select-field">
                        <option value="">{{ __('app.all_types') }}</option>
                        @foreach(config('immo.property_types') as $t)
                            <option value="{{ $t }}" {{ request('property_type') === $t ? 'selected' : '' }}>{{ __("app.$t") }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Country --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Country</label>
                    <div class="relative">
                        <select name="country" class="select-field pr-8">
                            <option value="">All Countries</option>
                            @foreach(config('immo.balkan_countries') as $key => $label)
                                <option value="{{ $key }}" {{ request('country') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>

                {{-- City --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ __('app.city') }}</label>
                    <input type="text" name="city" value="{{ request('city') }}"
                           placeholder="{{ __('app.city') }}..."
                           class="input-field"/>
                </div>

                {{-- Price --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ __('app.price') }}</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="input-field"/>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="input-field"/>
                    </div>
                </div>

                {{-- Bedrooms --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ __('app.bedrooms') }}</label>
                    <div class="flex gap-1.5">
                        @foreach([0, 1, 2, 3, 4] as $n)
                            <a href="{{ request()->fullUrlWithQuery(['bedrooms' => $n]) }}"
                               class="flex-1 text-center py-2 rounded-lg border text-sm transition-colors
                              {{ request('bedrooms') == $n
                                  ? 'bg-orange-500 border-orange-500 text-white'
                                  : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300' }}">
                                {{ $n === 4 ? '4+' : $n }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Surface --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ __('app.surface') }} (m²)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_surface" value="{{ request('min_surface') }}" placeholder="Min" class="input-field"/>
                        <input type="number" name="max_surface" value="{{ request('max_surface') }}" placeholder="Max" class="input-field"/>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    <i class="fa-solid fa-magnifying-glass"></i> {{ __('app.filter') }}
                </button>

            </form>
        </div>
    </div>

@endsection