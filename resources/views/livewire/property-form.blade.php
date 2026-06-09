<div>

    {{-- Validation errors summary --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
            <div class="flex items-center gap-2 text-red-700 dark:text-red-300 font-semibold mb-2 text-sm">
                <i class="fa-solid fa-circle-exclamation"></i>
                Please fix the following errors:
            </div>
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm text-red-600 dark:text-red-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-xmark text-xs"></i> {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- NO enctype on this form — Livewire 3 handles file uploads via its own endpoint --}}
    <form wire:submit.prevent="save">

        {{-- ── 1. BASIC INFO ──────────────────────────────────── --}}
        <div class="mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">1</span>
                Basic Information
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="title"
                           type="text"
                           class="input-field @error('title') border-red-400 @enderror"
                           placeholder="e.g. Bright 3-bedroom apartment near city centre"/>
                    @error('title')
                    <p class="text-red-500 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Listing Type <span class="text-red-500">*</span></label>
                        <select wire:model.live="listing_type" class="select-field">
                            <option value="sale">For Sale</option>
                            <option value="rental">For Rent</option>
                            <option value="purchase_request">Purchase Request</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Property Type <span class="text-red-500">*</span></label>
                        <select wire:model="property_type" class="select-field">
                            @foreach(config('immo.property_types') as $t)
                                <option value="{{ $t }}">{{ __("app.$t") }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                        Description <span class="text-red-500">*</span>
                        <span class="text-slate-400 font-normal ml-1">(min. 10 characters)</span>
                    </label>
                    <textarea wire:model="description"
                              rows="5"
                              class="input-field resize-none @error('description') border-red-400 @enderror"
                              placeholder="Describe the property — highlights, condition, neighbourhood..."></textarea>
                    @error('description')
                    <p class="text-red-500 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Status</label>
                    <select wire:model="status" class="select-field">
                        <option value="draft">Draft — not publicly visible</option>
                        <option value="active">Active — live and visible</option>
                        <option value="under_offer">Under Offer</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ── 2. LOCATION ─────────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">2</span>
                Location
            </h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Address <span class="text-red-500">*</span></label>
                    <input wire:model="address" type="text"
                           class="input-field @error('address') border-red-400 @enderror"
                           placeholder="12 Rue de la Paix"/>
                    @error('address')
                    <p class="text-red-500 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">City <span class="text-red-500">*</span></label>
                    <input wire:model="city" type="text"
                           class="input-field @error('city') border-red-400 @enderror"
                           placeholder="Paris"/>
                    @error('city')
                    <p class="text-red-500 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">ZIP Code</label>
                    <input wire:model="zip_code" type="text" class="input-field" placeholder="75001"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Country</label>
                    <input wire:model="country" type="text" class="input-field" placeholder="France"/>
                </div>
            </div>
        </div>

        {{-- ── 3. PRICE ─────────────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">3</span>
                Price
            </h3>
            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                        {{ $listing_type === 'rental' ? 'Monthly Rent' : 'Asking Price' }}
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-semibold pointer-events-none">€</span>
                        <input wire:model="price" type="number" min="0" step="any"
                               class="input-field pl-8 @error('price') border-red-400 @enderror"
                               placeholder="250000"/>
                    </div>
                    @error('price')
                    <p class="text-red-500 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Currency</label>
                    <select wire:model="currency" class="select-field">
                        @foreach(['EUR','USD','GBP','CHF'] as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="flex items-center gap-3 cursor-pointer w-fit">
                        <input type="checkbox" wire:model="price_negotiable"
                               class="w-4 h-4 rounded text-orange-500 focus:ring-orange-400 border-slate-300"/>
                        <span class="text-sm text-slate-700 dark:text-slate-300">Price is negotiable</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- ── 4. DETAILS ──────────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">4</span>
                Property Details
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Bedrooms</label>
                    <input wire:model="bedrooms" type="number" min="0" max="20" class="input-field"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Bathrooms</label>
                    <input wire:model="bathrooms" type="number" min="0" max="10" class="input-field"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Surface (m²)</label>
                    <input wire:model="surface_area" type="number" min="0" step="any" class="input-field" placeholder="85"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Land Area (m²)</label>
                    <input wire:model="land_area" type="number" min="0" step="any" class="input-field" placeholder="200"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Floor No.</label>
                    <input wire:model="floor_number" type="number" min="0" class="input-field" placeholder="3"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Total Floors</label>
                    <input wire:model="total_floors" type="number" min="1" class="input-field" placeholder="8"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Parking Spaces</label>
                    <input wire:model="parking_spaces" type="number" min="0" class="input-field"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Year Built</label>
                    <input wire:model="construction_year" type="number"
                           min="1800" max="{{ date('Y') }}"
                           class="input-field" placeholder="2005"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Energy Class</label>
                    <select wire:model="energy_class" class="select-field">
                        <option value="">— None —</option>
                        @foreach(['A','B','C','D','E','F','G'] as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- ── 5. FEATURES ─────────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">5</span>
                Features &amp; Amenities
            </h3>
            <div class="flex flex-wrap gap-2">
                @foreach(config('immo.features') as $feature)
                    <button type="button"
                            wire:click="toggleFeature('{{ $feature }}')"
                            class="px-3 py-1.5 rounded-full border text-sm font-medium transition-all
                            {{ in_array($feature, $features)
                                ? 'bg-orange-500 border-orange-500 text-white'
                                : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:border-orange-400 hover:text-orange-600' }}">
                        {{ __("app.$feature") }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ── 6. RENTAL DETAILS ────────────────────────────────── --}}
        @if($listing_type === 'rental')
            <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
                <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                    <span class="w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">6</span>
                    Rental Details
                </h3>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Monthly Charges (€)</label>
                        <input wire:model="charges" type="number" min="0" class="input-field" placeholder="150"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Security Deposit (€)</label>
                        <input wire:model="deposit" type="number" min="0" class="input-field"/>
                    </div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="furnished"
                               class="w-4 h-4 rounded text-orange-500 focus:ring-orange-400 border-slate-300"/>
                        <span class="text-sm text-slate-700 dark:text-slate-300">Furnished</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="pets_allowed"
                               class="w-4 h-4 rounded text-orange-500 focus:ring-orange-400 border-slate-300"/>
                        <span class="text-sm text-slate-700 dark:text-slate-300">Pets Allowed</span>
                    </label>
                </div>
            </div>
        @endif

        {{-- ── 7. COVER IMAGE ───────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
            <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold shrink-0">7</span>
                Cover Image
                <span class="text-xs font-normal text-slate-400">(optional)</span>
            </h3>

            {{-- Upload area --}}
            <div wire:loading.remove wire:target="cover_image">
                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl cursor-pointer hover:border-orange-400 hover:bg-orange-50 dark:hover:bg-orange-900/10 transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-400 mb-2"></i>
                    <span class="text-sm text-slate-500">Click to select image</span>
                    <span class="text-xs text-slate-400 mt-0.5">JPG, PNG or WEBP — max 4 MB</span>
                    <input wire:model="cover_image" type="file" accept="image/*" class="sr-only"/>
                </label>
            </div>

            {{-- Uploading spinner --}}
            <div wire:loading wire:target="cover_image"
                 class="flex items-center gap-3 p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-xl">
                <i class="fa-solid fa-spinner fa-spin text-orange-500"></i>
                <span class="text-sm text-orange-700 dark:text-orange-300">Uploading...</span>
            </div>

            {{-- New image preview --}}
            @if ($cover_image)
                <div class="mt-3 flex items-start gap-4">
                    <img src="{{ $cover_image->temporaryUrl() }}" alt="Preview"
                         class="w-40 h-28 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm"/>
                    <div>
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $cover_image->getClientOriginalName() }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ round($cover_image->getSize() / 1024) }} KB</p>
                        <button type="button"
                                wire:click="$set('cover_image', null)"
                                class="mt-2 text-xs text-red-500 hover:text-red-700 flex items-center gap-1">
                            <i class="fa-solid fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
            @elseif($propertyId && ($existing = \App\Models\Property::find($propertyId)?->main_image))
                <div class="mt-3 flex items-start gap-4">
                    <img src="{{ $existing }}" alt="Current cover"
                         class="w-40 h-28 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm"/>
                    <p class="text-xs text-slate-500 self-center">Current cover — upload a new image to replace it</p>
                </div>
            @endif

            @error('cover_image')
            <p class="text-red-500 text-xs mt-2"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
            @enderror
        </div>

        {{-- ── SUBMIT ───────────────────────────────────────────── --}}
        <div class="border-t border-slate-100 dark:border-slate-700 pt-6 flex flex-col sm:flex-row items-center gap-3">
            <button type="submit"
                    class="btn-primary w-full sm:w-auto px-10 py-3 text-base"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-70 cursor-not-allowed"
                    wire:target="save">
                <span wire:loading.remove wire:target="save">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    {{ $propertyId ? 'Update Listing' : 'Create Listing' }}
                </span>
                <span wire:loading wire:target="save">
                    <i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...
                </span>
            </button>
            <a href="{{ route('properties.my-listings') }}"
               class="btn-secondary w-full sm:w-auto px-10 py-3 text-base text-center">
                Cancel
            </a>
        </div>

    </form>
</div>