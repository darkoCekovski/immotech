@php
    $rd = $property?->rentalDetail;
    $val = fn ($field, $default = '') => old($field, $property?->{$field} ?? $default);
    $rdVal = fn ($field, $default = '') => old($field, $rd?->{$field} ?? $default);
    $features = old('features', $property?->features ?? []);
    $listingType = old('listing_type', $property?->listing_type ?? 'sale');
    $currentCountry = old('country', $property?->country ?? '');
    $currentCity = old('city', $property?->city ?? '');
    $currentZip  = old('zip_code', $property?->zip_code ?? '');
    $citiesData = config('immo.cities_by_country');
@endphp

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
        <div class="flex items-center gap-2 text-red-700 dark:text-red-300 font-semibold mb-2">
            <i class="fa-solid fa-circle-exclamation"></i> Please fix the following errors:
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

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
      x-data="{
          listingType: '{{ $listingType }}',
          features: @js($features),
          country: '{{ $currentCountry }}',
          city: '{{ $currentCity }}',
          zip: '{{ $currentZip }}',
          citiesData: @js($citiesData),
          get cities() {
              return this.country ? Object.keys(this.citiesData[this.country] ?? {}) : [];
          },
          onCountryChange() {
              this.city = '';
              this.zip = '';
          },
          onCityChange() {
              if (this.country && this.city && this.citiesData[this.country]) {
                  this.zip = this.citiesData[this.country][this.city] ?? '';
              } else {
                  this.zip = '';
              }
          }
      }">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    {{-- ── 1. BASIC INFO ──────────────────────────────────── --}}
    <div class="mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
            Basic Information
        </h3>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input name="title" type="text" value="{{ $val('title') }}"
                       class="input-field @error('title') border-red-400 @enderror"
                       placeholder="e.g. Modern 3-bedroom apartment near city centre"/>
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Listing Type <span class="text-red-500">*</span></label>
                    <select name="listing_type" x-model="listingType" class="select-field">
                        <option value="sale">For Sale</option>
                        <option value="rental">For Rent</option>
                        <option value="purchase_request">Purchase Request</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Property Type <span class="text-red-500">*</span></label>
                    <select name="property_type" class="select-field">
                        @foreach(config('immo.property_types') as $t)
                            <option value="{{ $t }}" {{ $val('property_type','apartment')===$t ? 'selected' : '' }}>{{ __("app.$t") }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                    Description <span class="text-red-500">*</span>
                    <span class="text-slate-400 font-normal ml-1">(min. 10 characters)</span>
                </label>
                <textarea name="description" rows="5"
                          class="input-field resize-none @error('description') border-red-400 @enderror"
                          placeholder="Describe the property...">{{ $val('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Status</label>
                <select name="status" class="select-field">
                    @foreach(['draft'=>'Draft — not publicly visible','active'=>'Active — live and visible','under_offer'=>'Under Offer','archived'=>'Archived'] as $k=>$lbl)
                        <option value="{{ $k }}" {{ $val('status','draft')===$k ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- ── 2. LOCATION ─────────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
            Location
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">

            {{-- Country --}}
            <div class="sm:col-span-2 sm:grid sm:grid-cols-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Country <span class="text-red-500">*</span></label>
                    <select name="country"
                            x-model="country"
                            @change="onCountryChange()"
                            class="select-field @error('country') border-red-400 @enderror">
                        <option value="">— Select country —</option>
                        @foreach(config('immo.balkan_countries') as $key => $label)
                            <option value="{{ $key }}" {{ $currentCountry===$key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('country') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- City (dependent on country) --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">City <span class="text-red-500">*</span></label>
                    <select name="city"
                            x-model="city"
                            @change="onCityChange()"
                            :disabled="!country"
                            class="select-field @error('city') border-red-400 @enderror disabled:opacity-50 disabled:cursor-not-allowed">
                        <option value="">— Select city —</option>
                        <template x-for="c in cities" :key="c">
                            <option :value="c" :selected="c === city" x-text="c"></option>
                        </template>
                    </select>
                    @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- ZIP (auto-filled) --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">ZIP / Postal Code</label>
                    <input name="zip_code"
                           type="text"
                           x-model="zip"
                           class="input-field bg-slate-50 dark:bg-slate-700/50"
                           placeholder="Auto-filled"/>
                </div>
            </div>

            {{-- Street address --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                <input name="address" type="text" value="{{ $val('address') }}"
                       class="input-field @error('address') border-red-400 @enderror"
                       placeholder="e.g. 12 Ilindenska Street"/>
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

        </div>
    </div>

    {{-- ── 3. PRICE ─────────────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">3</span>
            Price
        </h3>
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                    <span x-text="listingType === 'rental' ? 'Monthly Rent' : 'Asking Price'">Asking Price</span>
                    <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-semibold pointer-events-none">€</span>
                    <input name="price" type="number" min="0" step="any" value="{{ $val('price') }}"
                           class="input-field pl-8 @error('price') border-red-400 @enderror" placeholder="250000"/>
                </div>
                @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Currency</label>
                <select name="currency" class="select-field">
                    @foreach(config('immo.currencies') as $c)
                        <option value="{{ $c }}" {{ $val('currency','EUR')===$c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="flex items-center gap-3 cursor-pointer w-fit">
                    <input type="checkbox" name="price_negotiable" value="1"
                           {{ old('price_negotiable', $property?->price_negotiable) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-orange-500"/>
                    <span class="text-sm">Price is negotiable</span>
                </label>
            </div>
        </div>
    </div>

    {{-- ── 4. DETAILS ──────────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">4</span>
            Property Details
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Bedrooms</label>
                <input name="bedrooms" type="number" min="0" max="20" value="{{ $val('bedrooms','0') }}" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Bathrooms</label>
                <input name="bathrooms" type="number" min="0" max="10" value="{{ $val('bathrooms','1') }}" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Surface (m²)</label>
                <input name="surface_area" type="number" min="0" step="any" value="{{ $val('surface_area') }}" class="input-field" placeholder="85"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Land Area (m²)</label>
                <input name="land_area" type="number" min="0" step="any" value="{{ $val('land_area') }}" class="input-field" placeholder="200"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Floor No.</label>
                <input name="floor_number" type="number" min="0" value="{{ $val('floor_number') }}" class="input-field" placeholder="3"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Total Floors</label>
                <input name="total_floors" type="number" min="1" value="{{ $val('total_floors') }}" class="input-field" placeholder="8"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Parking Spaces</label>
                <input name="parking_spaces" type="number" min="0" value="{{ $val('parking_spaces','0') }}" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Year Built</label>
                <input name="construction_year" type="number" min="1800" max="{{ date('Y') }}" value="{{ $val('construction_year') }}" class="input-field" placeholder="2005"/></div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Energy Class</label>
                <select name="energy_class" class="select-field">
                    <option value="">— None —</option>
                    @foreach(['A','B','C','D','E','F','G'] as $c)
                        <option value="{{ $c }}" {{ $val('energy_class')===$c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- ── 5. FEATURES ─────────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">5</span>
            Features &amp; Amenities
        </h3>
        <div class="flex flex-wrap gap-2">
            @foreach(config('immo.features') as $feature)
                <button type="button"
                        @click="features.includes('{{ $feature }}') ? features = features.filter(f => f !== '{{ $feature }}') : features.push('{{ $feature }}')"
                        :class="features.includes('{{ $feature }}') ? 'bg-orange-500 border-orange-500 text-white' : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:border-orange-400 hover:text-orange-600'"
                        class="px-3 py-1.5 rounded-full border text-sm font-medium transition-all">
                    {{ __("app.$feature") }}
                </button>
            @endforeach
        </div>
        <template x-for="f in features" :key="f">
            <input type="hidden" name="features[]" :value="f"/>
        </template>
    </div>

    {{-- ── 6. RENTAL DETAILS ────────────────────────────────── --}}
    <div x-show="listingType === 'rental'" x-cloak
         class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">6</span>
            Rental Details
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Monthly Charges (€)</label>
                <input name="charges" type="number" min="0" value="{{ $rdVal('charges','0') }}" class="input-field" placeholder="150"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Security Deposit (€)</label>
                <input name="deposit" type="number" min="0" value="{{ $rdVal('deposit') }}" class="input-field"/></div>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="furnished" value="1"
                       {{ old('furnished', $rd?->furnished) ? 'checked' : '' }}
                       class="w-4 h-4 rounded text-orange-500"/>
                <span class="text-sm">Furnished</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="pets_allowed" value="1"
                       {{ old('pets_allowed', $rd?->pets_allowed) ? 'checked' : '' }}
                       class="w-4 h-4 rounded text-orange-500"/>
                <span class="text-sm">Pets Allowed</span>
            </label>
        </div>
    </div>

    {{-- ── 7. COVER IMAGE ───────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8"
         x-data="{ preview: null, fileName: '', fileSize: 0 }">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">7</span>
            Cover Image <span class="text-xs font-normal text-slate-400 ml-1">(optional)</span>
        </h3>
        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl cursor-pointer hover:border-orange-400 hover:bg-orange-50 dark:hover:bg-orange-900/10 transition-colors">
            <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-400 mb-2"></i>
            <span class="text-sm text-slate-500">Click to select — JPG, PNG, WEBP max 4 MB</span>
            <input name="cover_image" type="file" accept="image/*" class="sr-only"
                   @change="
                       const f = $event.target.files[0];
                       if (f) {
                           fileName = f.name;
                           fileSize = Math.round(f.size / 1024);
                           const r = new FileReader();
                           r.onload = (ev) => preview = ev.target.result;
                           r.readAsDataURL(f);
                       }
                   "/>
        </label>
        <div x-show="preview" x-cloak class="mt-3 flex items-start gap-4">
            <img :src="preview" alt="Preview" class="w-40 h-28 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm"/>
            <div>
                <p class="text-sm font-medium text-slate-700 dark:text-slate-300" x-text="fileName"></p>
                <p class="text-xs text-slate-500 mt-0.5" x-text="fileSize + ' KB'"></p>
            </div>
        </div>
        @if($property && $property->main_image)
            <div x-show="!preview" class="mt-3 flex items-start gap-4">
                <img src="{{ $property->main_image }}" alt="Current" class="w-40 h-28 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm"/>
                <p class="text-xs text-slate-500 self-center">Current cover — upload a new file to replace it</p>
            </div>
        @endif
        @error('cover_image') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
    </div>

    {{-- ── SUBMIT ───────────────────────────────────────────── --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-6 flex flex-col sm:flex-row items-center gap-3">
        <button type="submit" class="btn-primary w-full sm:w-auto px-10 py-3 text-base">
            <i class="fa-solid fa-floppy-disk mr-2"></i>
            {{ $property ? 'Update Listing' : 'Create Listing' }}
        </button>
        <a href="{{ route('properties.my-listings') }}" class="btn-secondary w-full sm:w-auto px-10 py-3 text-base text-center">
            Cancel
        </a>
    </div>
</form>

<style>[x-cloak] { display: none !important; }</style>