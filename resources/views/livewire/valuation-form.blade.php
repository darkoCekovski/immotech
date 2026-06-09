<div>
@if($submitted)
<div class="text-center py-8">
    <i class="fa-solid fa-check-circle text-5xl text-green-500 mb-4"></i>
    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Request submitted!</h3>
    <p class="text-slate-500 mb-6">We'll get back to you within 48 hours with your property valuation.</p>
    <a href="{{ route('home') }}" class="btn-primary">Back to Home</a>
</div>
@else
<form wire:submit="submit" class="space-y-6">
    {{-- Contact info --}}
    <div>
        <h3 class="font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
            <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs">1</span>
            Your Contact Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.your_name') }} *</label>
                <input wire:model="requester_name" type="text" class="input-field" placeholder="John Doe"/>
                @error('requester_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.your_email') }} *</label>
                <input wire:model="requester_email" type="email" class="input-field" placeholder="john@example.com"/>
                @error('requester_email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.your_phone') }}</label>
                <input wire:model="requester_phone" type="tel" class="input-field" placeholder="+33 6 ..."/>
            </div>
        </div>
    </div>

    {{-- Property info --}}
    <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
        <h3 class="font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
            <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs">2</span>
            Property Information
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.address') }} *</label>
                <input wire:model="property_address" type="text" class="input-field" placeholder="12 Rue de la Paix"/>
                @error('property_address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.city') }} *</label>
                <input wire:model="city" type="text" class="input-field" placeholder="Paris"/>
                @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.property_type') }} *</label>
                <select wire:model="property_type" class="select-field">
                    @foreach(config('immo.property_types') as $t)<option value="{{ $t }}">{{ __("app.$t") }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.surface') }} (m²) *</label>
                <input wire:model="surface_area" type="number" class="input-field" placeholder="85"/>
                @error('surface_area')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.bedrooms') }}</label>
                <select wire:model="bedrooms" class="select-field">
                    @foreach(range(0,8) as $n)<option value="{{ $n }}">{{ $n }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">{{ __('app.year_built') }}</label>
                <input wire:model="construction_year" type="number" class="input-field" placeholder="1990"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Condition</label>
                <select wire:model="condition" class="select-field">
                    <option value="excellent">Excellent</option>
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="needs_renovation">Needs Renovation</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">Purpose</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(['sell'=>'🏷️ Sell','rent'=>'🔑 Rent','purchase'=>'🛒 Purchase','insurance'=>'📋 Insurance'] as $v=>$l)
                    <label class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer {{ $valuation_purpose===$v ? 'border-orange-500 bg-orange-50 dark:bg-orange-900/20' : 'border-slate-200 dark:border-slate-700 hover:border-orange-300' }}">
                        <input type="radio" wire:model="valuation_purpose" value="{{ $v }}" class="sr-only"/>
                        <span class="text-sm font-medium">{{ $l }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1">Additional Notes</label>
                <textarea wire:model="additional_notes" rows="3" class="input-field resize-none" placeholder="Any special features or information about the property..."></textarea>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-primary w-full py-4 text-base" wire:loading.attr="disabled">
        <span wire:loading.remove><i class="fa-solid fa-paper-plane mr-2"></i> Request Free Valuation</span>
        <span wire:loading><i class="fa-solid fa-spinner fa-spin mr-2"></i> Submitting...</span>
    </button>
</form>
@endif
</div>
