@extends('layouts.app')
@section('title', $property->title)

@section('content')

    @php
        $isOwner     = auth()->check() && (auth()->id() === $property->user_id || auth()->user()->isAdmin());
        $galleryImgs = $property->gallery_images; // fully resolved URLs
        $hasImages   = count($galleryImgs) > 0;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Home</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('properties.index') }}" class="hover:text-orange-600">{{ __('app.all_properties') }}</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('properties.index', ['city' => $property->city]) }}"
               class="hover:text-orange-600">{{ $property->city }}</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-slate-900 dark:text-white truncate max-w-xs">{{ $property->title }}</span>
        </nav>

        {{-- Owner banner --}}
        @if($isOwner)
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4 p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-xl">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-house-user text-orange-500 text-xl"></i>
                    <div>
                        <p class="font-semibold text-orange-800 dark:text-orange-200 text-sm">This is your listing</p>
                        <p class="text-xs text-orange-600 dark:text-orange-400">
                            Status: <span class="font-semibold capitalize">{{ $property->status }}</span>
                            &nbsp;·&nbsp; {{ number_format($property->views_count) }} views
                            @if($property->published_at)
                                &nbsp;·&nbsp; Published {{ $property->published_at->format('d M Y, H:i') }}
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('properties.edit', $property) }}" class="btn-primary text-sm">
                        <i class="fa-solid fa-pencil"></i> Edit Listing
                    </a>
                    <form method="POST" action="{{ route('properties.destroy', $property) }}"
                          onsubmit="return confirm('Delete this listing? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="btn-secondary text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 border-red-200 dark:border-red-800">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">

            {{-- ── LEFT COLUMN ─────────────────────────────────── --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- ── GALLERY with Lightbox ─────────────────── --}}
                <div x-data="{
                    open: false,
                    current: 0,
                    images: {{ Js::from($galleryImgs) }},
                    prev() { this.current = (this.current - 1 + this.images.length) % this.images.length },
                    next() { this.current = (this.current + 1) % this.images.length },
                    openAt(i) { this.current = i; this.open = true }
                 }"
                     @keydown.escape.window="open = false"
                     @keydown.arrow-left.window="if(open) prev()"
                     @keydown.arrow-right.window="if(open) next()">

                    @if($hasImages)
                        {{-- Main Swiper --}}
                        <div class="swiper gallery-main-swiper rounded-xl overflow-hidden relative">
                            <div class="swiper-wrapper">
                                @foreach($galleryImgs as $i => $img)
                                    <div class="swiper-slide cursor-zoom-in" @click="openAt({{ $i }})">
                                        <div class="aspect-[16/9] bg-slate-200 dark:bg-slate-800">
                                            <img src="{{ $img }}" alt="{{ $property->title }}"
                                                 class="w-full h-full object-cover"/>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="gallery-prev absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 dark:bg-slate-800/80 rounded-full flex items-center justify-center shadow hover:bg-white transition-colors">
                                <i class="fa-solid fa-chevron-left text-slate-700 dark:text-slate-200"></i>
                            </button>
                            <button class="gallery-next absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 dark:bg-slate-800/80 rounded-full flex items-center justify-center shadow hover:bg-white transition-colors">
                                <i class="fa-solid fa-chevron-right text-slate-700 dark:text-slate-200"></i>
                            </button>

                            {{-- Badges --}}
                            @php
                                $badgeClass = match($property->listing_type) { 'sale' => 'badge-sale', 'rental' => 'badge-rent', default => 'badge-request' };
                                $badgeLabel = match($property->listing_type) { 'sale' => __('app.for_sale'), 'rental' => __('app.for_rent'), default => __('app.purchase_requests') };
                            @endphp
                            <div class="absolute top-3 left-3 z-10 flex gap-2 pointer-events-none">
                                <span class="badge {{ $badgeClass }} shadow">{{ $badgeLabel }}</span>
                                @if($property->is_featured)
                                    <span class="badge badge-new shadow">⭐ {{ __('app.featured') }}</span>
                                @endif
                            </div>
                            <div class="absolute bottom-3 right-3 z-10 bg-black/60 text-white text-xs px-2.5 py-1 rounded-full pointer-events-none flex items-center gap-1.5">
                                <i class="fa-solid fa-images"></i> {{ count($galleryImgs) }} photos
                                <span class="text-white/60 ml-1">· click to expand</span>
                            </div>
                        </div>

                        {{-- Thumbnails --}}
                        @if(count($galleryImgs) > 1)
                            <div class="swiper gallery-thumbs-swiper mt-2">
                                <div class="swiper-wrapper">
                                    @foreach($galleryImgs as $i => $img)
                                        <div class="swiper-slide cursor-pointer rounded-lg overflow-hidden opacity-50 hover:opacity-90 transition-opacity"
                                             @click="openAt({{ $i }})">
                                            <img src="{{ $img }}" alt="" class="w-full aspect-[4/3] object-cover"/>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    @else
                        {{-- No images placeholder --}}
                        <div class="aspect-[16/9] bg-slate-100 dark:bg-slate-800 rounded-xl flex flex-col items-center justify-center border-2 border-dashed border-slate-300 dark:border-slate-600">
                            <i class="fa-solid fa-house text-6xl text-slate-300 dark:text-slate-600 mb-3"></i>
                            <p class="text-sm text-slate-400 dark:text-slate-500 font-medium">No photos available</p>
                            @if($isOwner)
                                <a href="{{ route('properties.edit', $property) }}"
                                   class="mt-3 text-xs text-orange-500 hover:text-orange-600 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-plus-circle"></i> Add photos by editing the listing
                                </a>
                            @endif
                        </div>
                    @endif

                    {{-- ── LIGHTBOX OVERLAY ──────────────────────────── --}}
                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-[999] bg-black/95 flex items-center justify-center"
                         @click.self="open = false">

                        {{-- Close --}}
                        <button @click="open = false"
                                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>

                        {{-- Counter --}}
                        <div class="absolute top-4 left-1/2 -translate-x-1/2 text-white/60 text-sm z-10">
                            <span x-text="current + 1"></span> / <span x-text="images.length"></span>
                        </div>

                        {{-- Prev --}}
                        <button @click.stop="prev()"
                                class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-chevron-left text-xl"></i>
                        </button>

                        {{-- Image --}}
                        <div class="w-full h-full flex items-center justify-center px-20 py-16">
                            <img :src="images[current]"
                                 :alt="'Photo ' + (current + 1)"
                                 class="max-w-full max-h-full object-contain rounded-lg shadow-2xl select-none"
                                 draggable="false"/>
                        </div>

                        {{-- Next --}}
                        <button @click.stop="next()"
                                class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center text-white transition-colors z-10">
                            <i class="fa-solid fa-chevron-right text-xl"></i>
                        </button>

                        {{-- Dot indicators --}}
                        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                            <template x-for="(img, i) in images" :key="i">
                                <button @click.stop="current = i"
                                        :class="i === current ? 'bg-white w-5' : 'bg-white/40 w-2'"
                                        class="h-2 rounded-full transition-all duration-200"></button>
                            </template>
                        </div>
                    </div>

                </div>{{-- end x-data gallery --}}

                {{-- ── Title + Key Info ─────────────────────── --}}
                <div class="card p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">{{ $property->title }}</h1>
                            <div class="flex items-center gap-1.5 text-slate-500 text-sm mt-1">
                                <i class="fa-solid fa-location-dot text-orange-400"></i>
                                {{ $property->address }}
                                , {{ $property->city }}{{ $property->zip_code ? ', '.$property->zip_code : '' }}
                            </div>
                            {{-- Published date --}}
                            @if($property->published_at)
                                <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-1.5">
                                    <i class="fa-regular fa-clock"></i>
                                    Listed on {{ $property->published_at->format('d M Y') }}
                                    at {{ $property->published_at->format('H:i') }}
                                    <span class="text-slate-300">·</span>
                                    {{ $property->published_at->diffForHumans() }}
                                </div>
                            @endif
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-2xl sm:text-3xl font-bold text-orange-600">{{ $property->formatted_price }}</div>
                            @if($property->is_rental)
                                <div class="text-sm text-slate-500 mt-0.5">{{ __('app.per_month') }}</div>
                            @endif
                            @if($property->price_negotiable)
                                <div class="text-xs text-green-600 font-medium mt-0.5">{{ __('app.negotiable') }}</div>
                            @endif
                            @if($property->price_per_sqm && $property->surface_area)
                                <div class="text-xs text-slate-400 mt-1">{{ number_format($property->price_per_sqm) }}
                                    €/m²
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @if($property->surface_area)
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-expand text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold">{{ number_format($property->surface_area) }}</div>
                                <div class="text-xs text-slate-500">m²</div>
                            </div>
                        @endif
                        @if($property->bedrooms > 0)
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-bed text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold">{{ $property->bedrooms }}</div>
                                <div class="text-xs text-slate-500">{{ __('app.bedrooms') }}</div>
                            </div>
                        @endif
                        @if($property->bathrooms > 0)
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-shower text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold">{{ $property->bathrooms }}</div>
                                <div class="text-xs text-slate-500">{{ __('app.bathrooms') }}</div>
                            </div>
                        @endif
                        @if($property->parking_spaces > 0)
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3 text-center">
                                <i class="fa-solid fa-car text-orange-400 mb-1 block"></i>
                                <div class="text-lg font-bold">{{ $property->parking_spaces }}</div>
                                <div class="text-xs text-slate-500">{{ __('app.parking') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-3">{{ __('app.description') }}</h2>
                    <div class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">
                        {!! nl2br(e($property->description)) !!}
                    </div>
                </div>

                {{-- Details table --}}
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Property Details</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                        @foreach([
                            ['Type',                        __("app.{$property->property_type}")],
                            [$property->surface_area        ? 'Surface'              : null, $property->surface_area    ? number_format($property->surface_area).' m²'  : null],
                            [$property->land_area           ? 'Land Area'            : null, $property->land_area       ? number_format($property->land_area).' m²'      : null],
                            [$property->floor_number !== null ? __('app.floor')      : null, $property->floor_number !== null ? $property->floor_number.($property->total_floors ? '/'.$property->total_floors : '') : null],
                            [$property->construction_year   ? __('app.year_built')   : null, $property->construction_year],
                            [$property->energy_class        ? __('app.energy_class') : null, $property->energy_class],
                            [$property->parking_spaces      ? __('app.parking')      : null, $property->parking_spaces.' spaces'],
                            ['Reference',                   '#'.str_pad($property->id, 6, '0', STR_PAD_LEFT)],
                            ['Views',                       number_format($property->views_count)],
                        ] as [$label, $value])
                            @if($label && $value)
                                <div class="flex justify-between items-center py-2.5 border-b border-slate-100 dark:border-slate-700 last:border-0">
                                    <dt class="text-sm text-slate-500">{{ $label }}</dt>
                                    <dd class="text-sm font-medium text-slate-900 dark:text-white">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>

                {{-- Rental Details --}}
                @if($property->is_rental && $property->rentalDetail)
                    @php $rd = $property->rentalDetail; @endphp
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Rental Information</h2>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8">
                            @foreach([
                                ['Monthly Rent',         number_format($rd->monthly_rent).' €'],
                                [$rd->charges > 0   ? __('app.charges')       : null, $rd->charges > 0   ? number_format($rd->charges).' €/month'  : null],
                                [$rd->deposit > 0   ? __('app.deposit')       : null, $rd->deposit > 0   ? number_format($rd->deposit).' €'        : null],
                                [$rd->agency_fees > 0 ? __('app.agency_fees') : null, $rd->agency_fees > 0 ? number_format($rd->agency_fees).' €' : null],
                                [__('app.furnished'),    $rd->furnished    ? '✅ Yes' : '❌ No'],
                                [__('app.pets_allowed'), $rd->pets_allowed ? '✅ Yes' : '❌ No'],
                                [$rd->available_from ? __('app.available_from') : null, $rd->available_from?->format('d/m/Y')],
                            ] as [$label, $value])
                                @if($label && $value)
                                    <div class="flex justify-between items-center py-2.5 border-b border-slate-100 dark:border-slate-700 last:border-0">
                                        <dt class="text-sm text-slate-500">{{ $label }}</dt>
                                        <dd class="text-sm font-medium text-slate-900 dark:text-white">{{ $value }}</dd>
                                    </div>
                                @endif
                            @endforeach
                        </dl>
                    </div>
                @endif

                {{-- Features --}}
                @if($property->features && count($property->features) > 0)
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">{{ __('app.features') }}</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($property->features as $feature)
                                <span class="flex items-center gap-1.5 px-3 py-1.5 bg-orange-50 dark:bg-orange-900/20 text-orange-700 dark:text-orange-300 rounded-full text-sm font-medium">
                        <i class="fa-solid fa-check text-xs"></i> {{ __("app.$feature") }}
                    </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Energy class --}}
                @if($property->energy_class)
                    <div class="card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">{{ __('app.energy_class') }}</h2>
                        <div class="flex items-end gap-2">
                            @foreach(['A','B','C','D','E','F','G'] as $i => $class)
                                @php
                                    $colors   = ['A'=>'bg-green-500','B'=>'bg-lime-500','C'=>'bg-yellow-400','D'=>'bg-amber-500','E'=>'bg-orange-500','F'=>'bg-red-500','G'=>'bg-red-700'];
                                    $isActive = $property->energy_class === $class;
                                @endphp
                                <div class="flex flex-col items-center gap-1">
                                    <span class="text-xs font-bold {{ $isActive ? 'text-slate-900 dark:text-white' : 'text-slate-400' }}">{{ $class }}</span>
                                    <div class="{{ $colors[$class] }} {{ $isActive ? 'scale-110 ring-2 ring-offset-2 ring-slate-400 dark:ring-slate-600 shadow-md' : 'opacity-40' }} rounded-sm w-8 transition-all"
                                         style="height: {{ 20 + $i * 6 }}px;"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- ── Contact form — same width, below energy class, only for non-owners ── --}}
                @if(!$isOwner)
                    <div class="card p-5 sm:p-6" id="contact-form">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                            <i class="fa-solid fa-envelope text-orange-500 mr-2"></i>{{ __('app.contact_form_title') }}
                        </h2>
                        @livewire('inquiry-form', ['property' => $property])
                    </div>
                @endif

                {{-- ── Similar Properties — always last in left column ── --}}
                @if($similar->isNotEmpty())
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">{{ __('app.similar_properties') }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($similar as $prop)
                                <x-property-card :property="$prop"/>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>{{-- end left column --}}

            {{-- ── RIGHT SIDEBAR ──────────────────────────────────── --}}
            <div>
                <div class="sticky top-20 space-y-5">

                    {{-- Price card --}}
                    <div class="card p-5">
                        <div class="text-center mb-4">
                            <div class="text-3xl font-bold text-orange-600">{{ $property->formatted_price }}</div>
                            @if($property->is_rental)
                                <div class="text-slate-500 text-sm mt-0.5">{{ __('app.per_month') }}</div>
                            @endif
                            @if($property->price_per_sqm && $property->surface_area)
                                <div class="text-xs text-slate-400 mt-1">{{ number_format($property->price_per_sqm) }}
                                    €/m²
                                </div>
                            @endif
                            @if($property->price_negotiable)
                                <div class="text-xs text-green-600 font-medium mt-1">{{ __('app.negotiable') }}</div>
                            @endif
                        </div>

                        @if($isOwner)
                            {{-- Owner: edit / delete --}}
                            <div class="space-y-2">
                                <a href="{{ route('properties.edit', $property) }}"
                                   class="btn-primary w-full text-center py-3">
                                    <i class="fa-solid fa-pencil"></i> Edit This Listing
                                </a>
                                <div class="flex gap-2">
                                    <a href="{{ route('properties.index', ['city' => $property->city]) }}"
                                       class="btn-secondary flex-1 text-center text-sm py-2.5">
                                        <i class="fa-solid fa-magnifying-glass"></i> See Similar
                                    </a>
                                    <form method="POST" action="{{ route('properties.destroy', $property) }}"
                                          onsubmit="return confirm('Delete this listing?')" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-full btn-secondary text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 border-red-200 dark:border-red-800 text-sm py-2.5">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Owner stats --}}
                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ number_format($property->views_count) }}</div>
                                    <div class="text-xs text-slate-500">Views</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $property->favorites_count }}</div>
                                    <div class="text-xs text-slate-500">Saved</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $property->inquiries()->count() }}</div>
                                    <div class="text-xs text-slate-500">Inquiries</div>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between text-sm">
                                <span class="text-slate-500">Status</span>
                                <span class="badge capitalize {{ match($property->status) {
                            'active'        => 'badge-sale',
                            'under_offer'   => 'badge-rent',
                            'sold','rented' => 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300',
                            default         => 'badge-request',
                        } }}">{{ $property->status }}</span>
                            </div>

                        @else
                            {{-- Visitor: contact + favourite --}}
                            <div class="space-y-2">
                                <a href="#contact-form" class="btn-primary w-full text-center py-3">
                                    <i class="fa-solid fa-envelope"></i> {{ __('app.contact_agent') }}
                                </a>
                                <a href="#contact-form" class="btn-secondary w-full text-center py-3">
                                    <i class="fa-solid fa-calendar"></i> {{ __('app.schedule_visit') }}
                                </a>
                                @auth
                                    <button type="button"
                                            data-url="{{ route('properties.favorite', $property->id) }}"
                                            data-favorited="{{ auth()->user()->hasFavorited($property) ? 'true' : 'false' }}"
                                            onclick="toggleFav(this)"
                                            class="fav-btn btn-ghost w-full py-3 border border-slate-300 dark:border-slate-600 rounded-lg">
                                        <i class="{{ auth()->user()->hasFavorited($property) ? 'fa-solid text-red-500' : 'fa-regular text-slate-400' }} fa-heart mr-2"></i>
                                        <span class="fav-label">{{ auth()->user()->hasFavorited($property) ? 'Saved' : __('app.favorites') }}</span>
                                    </button>
                                @endauth
                            </div>

                            {{-- Agent card --}}
                            @if($property->owner)
                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $property->owner->avatar_url }}" alt="{{ $property->owner->name }}"
                                             class="w-11 h-11 rounded-full object-cover shrink-0"/>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-sm text-slate-900 dark:text-white truncate">{{ $property->owner->name }}</div>
                                            <div class="text-xs text-slate-500 truncate">{{ $property->owner->agency_name ?? ucfirst($property->owner->role) }}</div>
                                            @if($property->owner->is_verified)
                                                <div class="text-xs text-green-600 flex items-center gap-1 mt-0.5">
                                                    <i class="fa-solid fa-circle-check text-xs"></i> Verified
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @if($property->owner->phone)
                                        <a href="tel:{{ $property->owner->phone }}"
                                           class="flex items-center gap-2 mt-3 text-sm text-slate-600 dark:text-slate-300 hover:text-orange-600 transition-colors">
                                            <i class="fa-solid fa-phone text-orange-400"></i> {{ $property->owner->phone }}
                                        </a>
                                    @endif
                                </div>
                            @endif

                            {{-- Visitor stats --}}
                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 grid grid-cols-2 gap-3 text-center text-xs text-slate-500">
                                <div>
                                    <i class="fa-solid fa-eye text-slate-300 block text-lg mb-1"></i>{{ number_format($property->views_count) }}
                                    views
                                </div>
                                <div>
                                    <i class="fa-solid fa-heart text-slate-300 block text-lg mb-1"></i>{{ $property->favorites_count }}
                                    saved
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Share --}}
                    <div class="card p-4">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Share this property</p>
                        <div class="flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($property->title.' '.request()->url()) }}"
                               target="_blank"
                               class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-lg bg-green-500 text-white text-xs font-medium hover:bg-green-600 transition-colors">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <button onclick="navigator.clipboard.writeText('{{ request()->url() }}').then(() => { this.innerHTML = '<i class=\'fa-solid fa-check\'></i>'; setTimeout(() => this.innerHTML = '<i class=\'fa-solid fa-link\'></i>', 2000) })"
                                    class="flex-1 flex items-center justify-center py-2 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium hover:bg-slate-300 dark:hover:bg-slate-600 transition-colors">
                                <i class="fa-solid fa-link"></i>
                            </button>
                        </div>
                    </div>

                </div>{{-- end sticky --}}
            </div>{{-- end sidebar --}}

        </div>{{-- end grid --}}
    </div>

    <style>[x-cloak] {
            display: none !important;
        }</style>
@endsection