<footer class="bg-slate-900 dark:bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

            {{-- Brand --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center font-bold shadow-md">IT</div>
                    <span class="font-bold text-xl">Immo<span class="text-orange-400">Tech</span></span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-5">
                    Your trusted real estate platform across the Balkans — Macedonia, Greece, Serbia, Croatia and more.
                </p>
                <div class="flex gap-2">
                    @foreach([
                        ['fab fa-facebook-f',  '#'],
                        ['fab fa-instagram',   '#'],
                        ['fab fa-linkedin-in', '#'],
                        ['fab fa-youtube',     '#'],
                    ] as [$icon, $href])
                        <a href="{{ $href }}"
                           class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-orange-500 flex items-center justify-center transition-colors">
                            <i class="{{ $icon }} text-sm"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Properties --}}
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Properties</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('properties.index', ['listing_type'=>'sale']) }}"    class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.for_sale') }}</a></li>
                    <li><a href="{{ route('properties.index', ['listing_type'=>'rental']) }}"  class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.for_rent') }}</a></li>
                    <li><a href="{{ route('properties.index', ['listing_type'=>'purchase_request']) }}" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.purchase_requests') }}</a></li>
                    <li><a href="{{ route('properties.create') }}"                             class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.new_listing') }}</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Services</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('valuations.create') }}" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.estimate') }}</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Mortgage Calculator</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Market Reports</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">Find an Agent</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="font-semibold text-sm uppercase tracking-wider text-slate-300 mb-4">Company</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.footer_about') }}</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.footer_contact') }}</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.footer_privacy') }}</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-orange-400 transition-colors">{{ __('app.footer_terms') }}</a></li>
                </ul>
            </div>
        </div>

        {{-- Countries bar --}}
        <div class="border-t border-slate-800 pt-6 pb-4">
            <p class="text-xs text-slate-500 text-center mb-3">Serving properties across</p>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs text-slate-500">
                @foreach(config('immo.balkan_countries') as $key => $label)
                    <a href="{{ route('properties.index', ['country' => $key]) }}" class="hover:text-orange-400 transition-colors">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        {{-- Bottom --}}
        <div class="border-t border-slate-800 pt-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">
                {{ str_replace(':year', date('Y'), __('app.footer_copyright')) }}
            </p>

            <div class="flex items-center flex-wrap gap-2 justify-center">
                @foreach(config('immo.supported_locales') as $code => $info)
                    <button onclick="setLocale('{{ $code }}')"
                            title="{{ $info['native'] }} — {{ $info['name'] }}"
                            class="transition-all duration-200 hover:scale-125 rounded-md overflow-hidden
                       {{ app()->getLocale() === $code
                           ? 'ring-2 ring-orange-400 ring-offset-2 ring-offset-slate-900 scale-110'
                           : 'opacity-60 hover:opacity-100' }}"
                            style="width:28px; height:20px;">
            <span class="fi fi-{{ $info['country_code'] }} block w-full h-full"
                  style="background-size:cover; border-radius:2px;"></span>
                    </button>
                @endforeach
            </div>
        </div>

    </div>
</footer>