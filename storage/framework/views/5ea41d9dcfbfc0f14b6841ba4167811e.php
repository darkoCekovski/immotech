<?php
    $rd = $property?->rentalDetail;
    $val = fn ($field, $default = '') => old($field, $property?->{$field} ?? $default);
    $rdVal = fn ($field, $default = '') => old($field, $rd?->{$field} ?? $default);
    $features = old('features', $property?->features ?? []);
    $listingType = old('listing_type', $property?->listing_type ?? 'sale');
    $currentCountry = old('country', $property?->country ?? '');
    $currentCity = old('city', $property?->city ?? '');
    $currentZip  = old('zip_code', $property?->zip_code ?? '');
    $citiesData = config('immo.cities_by_country');
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
        <div class="flex items-center gap-2 text-red-700 dark:text-red-300 font-semibold mb-2">
            <i class="fa-solid fa-circle-exclamation"></i> Please fix the following errors:
        </div>
        <ul class="space-y-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="text-sm text-red-600 dark:text-red-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-xmark text-xs"></i> <?php echo e($error); ?>

                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<form action="<?php echo e($action); ?>" method="POST" enctype="multipart/form-data"
      x-data="{
          listingType: '<?php echo e($listingType); ?>',
          features: <?php echo \Illuminate\Support\Js::from($features)->toHtml() ?>,
          country: '<?php echo e($currentCountry); ?>',
          city: '<?php echo e($currentCity); ?>',
          zip: '<?php echo e($currentZip); ?>',
          citiesData: <?php echo \Illuminate\Support\Js::from($citiesData)->toHtml() ?>,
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
    <?php echo csrf_field(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($method === 'PUT'): ?> <?php echo method_field('PUT'); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
            Basic Information
        </h3>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Title <span class="text-red-500">*</span></label>
                <input name="title" type="text" value="<?php echo e($val('title')); ?>"
                       class="input-field <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="e.g. Modern 3-bedroom apartment near city centre"/>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.property_types'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t); ?>" <?php echo e($val('property_type','apartment')===$t ? 'selected' : ''); ?>><?php echo e(__("app.$t")); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">
                    Description <span class="text-red-500">*</span>
                    <span class="text-slate-400 font-normal ml-1">(min. 10 characters)</span>
                </label>
                <textarea name="description" rows="5"
                          class="input-field resize-none <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                          placeholder="Describe the property..."><?php echo e($val('description')); ?></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Status</label>
                <select name="status" class="select-field">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['draft'=>'Draft — not publicly visible','active'=>'Active — live and visible','under_offer'=>'Under Offer','archived'=>'Archived']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>" <?php echo e($val('status','draft')===$k ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
        </div>
    </div>

    
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
            Location
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">

            
            <div class="sm:col-span-2 sm:grid sm:grid-cols-3 sm:gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">Country <span class="text-red-500">*</span></label>
                    <select name="country"
                            x-model="country"
                            @change="onCountryChange()"
                            class="select-field <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <option value="">— Select country —</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.balkan_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e($currentCountry===$key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">City <span class="text-red-500">*</span></label>
                    <select name="city"
                            x-model="city"
                            @change="onCityChange()"
                            :disabled="!country"
                            class="select-field <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> disabled:opacity-50 disabled:cursor-not-allowed">
                        <option value="">— Select city —</option>
                        <template x-for="c in cities" :key="c">
                            <option :value="c" :selected="c === city" x-text="c"></option>
                        </template>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">ZIP / Postal Code</label>
                    <input name="zip_code"
                           type="text"
                           x-model="zip"
                           class="input-field bg-slate-50 dark:bg-slate-700/50"
                           placeholder="Auto-filled"/>
                </div>
            </div>

            
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                <input name="address" type="text" value="<?php echo e($val('address')); ?>"
                       class="input-field <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="e.g. 12 Ilindenska Street"/>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>
    </div>

    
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
                    <input name="price" type="number" min="0" step="any" value="<?php echo e($val('price')); ?>"
                           class="input-field pl-8 <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="250000"/>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Currency</label>
                <select name="currency" class="select-field">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.currencies'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c); ?>" <?php echo e($val('currency','EUR')===$c ? 'selected' : ''); ?>><?php echo e($c); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="flex items-center gap-3 cursor-pointer w-fit">
                    <input type="checkbox" name="price_negotiable" value="1"
                           <?php echo e(old('price_negotiable', $property?->price_negotiable) ? 'checked' : ''); ?>

                           class="w-4 h-4 rounded text-orange-500"/>
                    <span class="text-sm">Price is negotiable</span>
                </label>
            </div>
        </div>
    </div>

    
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">4</span>
            Property Details
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Bedrooms</label>
                <input name="bedrooms" type="number" min="0" max="20" value="<?php echo e($val('bedrooms','0')); ?>" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Bathrooms</label>
                <input name="bathrooms" type="number" min="0" max="10" value="<?php echo e($val('bathrooms','1')); ?>" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Surface (m²)</label>
                <input name="surface_area" type="number" min="0" step="any" value="<?php echo e($val('surface_area')); ?>" class="input-field" placeholder="85"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Land Area (m²)</label>
                <input name="land_area" type="number" min="0" step="any" value="<?php echo e($val('land_area')); ?>" class="input-field" placeholder="200"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Floor No.</label>
                <input name="floor_number" type="number" min="0" value="<?php echo e($val('floor_number')); ?>" class="input-field" placeholder="3"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Total Floors</label>
                <input name="total_floors" type="number" min="1" value="<?php echo e($val('total_floors')); ?>" class="input-field" placeholder="8"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Parking Spaces</label>
                <input name="parking_spaces" type="number" min="0" value="<?php echo e($val('parking_spaces','0')); ?>" class="input-field"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Year Built</label>
                <input name="construction_year" type="number" min="1800" max="<?php echo e(date('Y')); ?>" value="<?php echo e($val('construction_year')); ?>" class="input-field" placeholder="2005"/></div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Energy Class</label>
                <select name="energy_class" class="select-field">
                    <option value="">— None —</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['A','B','C','D','E','F','G']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c); ?>" <?php echo e($val('energy_class')===$c ? 'selected' : ''); ?>><?php echo e($c); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>
            </div>
        </div>
    </div>

    
    <div class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">5</span>
            Features &amp; Amenities
        </h3>
        <div class="flex flex-wrap gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('immo.features'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button"
                        @click="features.includes('<?php echo e($feature); ?>') ? features = features.filter(f => f !== '<?php echo e($feature); ?>') : features.push('<?php echo e($feature); ?>')"
                        :class="features.includes('<?php echo e($feature); ?>') ? 'bg-orange-500 border-orange-500 text-white' : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300 hover:border-orange-400 hover:text-orange-600'"
                        class="px-3 py-1.5 rounded-full border text-sm font-medium transition-all">
                    <?php echo e(__("app.$feature")); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <template x-for="f in features" :key="f">
            <input type="hidden" name="features[]" :value="f"/>
        </template>
    </div>

    
    <div x-show="listingType === 'rental'" x-cloak
         class="border-t border-slate-100 dark:border-slate-700 pt-8 mb-8">
        <h3 class="font-bold text-slate-900 dark:text-white mb-5 flex items-center gap-2">
            <span class="w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">6</span>
            Rental Details
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Monthly Charges (€)</label>
                <input name="charges" type="number" min="0" value="<?php echo e($rdVal('charges','0')); ?>" class="input-field" placeholder="150"/></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Security Deposit (€)</label>
                <input name="deposit" type="number" min="0" value="<?php echo e($rdVal('deposit')); ?>" class="input-field"/></div>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="furnished" value="1"
                       <?php echo e(old('furnished', $rd?->furnished) ? 'checked' : ''); ?>

                       class="w-4 h-4 rounded text-orange-500"/>
                <span class="text-sm">Furnished</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="pets_allowed" value="1"
                       <?php echo e(old('pets_allowed', $rd?->pets_allowed) ? 'checked' : ''); ?>

                       class="w-4 h-4 rounded text-orange-500"/>
                <span class="text-sm">Pets Allowed</span>
            </label>
        </div>
    </div>

    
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($property && $property->main_image): ?>
            <div x-show="!preview" class="mt-3 flex items-start gap-4">
                <img src="<?php echo e($property->main_image); ?>" alt="Current" class="w-40 h-28 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm"/>
                <p class="text-xs text-slate-500 self-center">Current cover — upload a new file to replace it</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['cover_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-2"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="border-t border-slate-100 dark:border-slate-700 pt-6 flex flex-col sm:flex-row items-center gap-3">
        <button type="submit" class="btn-primary w-full sm:w-auto px-10 py-3 text-base">
            <i class="fa-solid fa-floppy-disk mr-2"></i>
            <?php echo e($property ? 'Update Listing' : 'Create Listing'); ?>

        </button>
        <a href="<?php echo e(route('properties.my-listings')); ?>" class="btn-secondary w-full sm:w-auto px-10 py-3 text-base text-center">
            Cancel
        </a>
    </div>
</form>

<style>[x-cloak] { display: none !important; }</style><?php /**PATH C:\MyProjects\immotech-final\resources\views/properties/_form.blade.php ENDPATH**/ ?>