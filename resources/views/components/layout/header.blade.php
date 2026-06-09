@props(['transparent' => false])

<header
        x-data="{
        scrolled: window.scrollY > 40,
        mobileMenu: false,
        themeOpen: false,
        langOpen: false,
        userOpen: false,
        theme: localStorage.getItem('immotech_theme') || 'system'
    }"
        @scroll.window="scrolled = window.scrollY > 40"
        :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
        ? 'bg-white/95 dark:bg-slate-900/95 border-b border-slate-200 dark:border-slate-800 shadow-sm'
        : 'bg-transparent border-b border-white/10'"
        class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-md">
                    IT
                </div>
                <span class="font-bold text-xl"
                      :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                          ? 'text-slate-900 dark:text-white'
                          : 'text-white'">
                    Immo<span class="text-orange-400">Tech</span>
                </span>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-0.5">
                @foreach([
                    [route('properties.index', ['listing_type'=>'sale']),    __('app.buy')],
                    [route('properties.index', ['listing_type'=>'rental']),  __('app.rent')],
                    [route('properties.create'),                             __('app.sell')],
                    [route('valuations.create'),                             __('app.estimate')],
                ] as [$href, $label])
                    <a href="{{ $href }}"
                       :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                       ? 'text-slate-600 dark:text-slate-300 hover:text-orange-600 dark:hover:text-orange-400 hover:bg-slate-100 dark:hover:bg-slate-800'
                       : 'text-white/90 hover:text-white hover:bg-white/10'"
                       class="px-3 py-2 rounded-lg font-medium text-sm transition-all">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            {{-- Right controls --}}
            <div class="flex items-center gap-1">

                {{-- Language --}}
                <div class="relative hidden sm:block" @click.away="langOpen=false">
                    <button @click="langOpen=!langOpen"
                            :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                : 'text-white/90 hover:bg-white/10'"
                            class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg transition-all">
                        <span class="fi fi-{{ config('immo.supported_locales')[app()->getLocale()]['country_code'] ?? 'gb' }} fis rounded-sm text-base w-5 h-5 inline-block"></span>
                        <span class="text-xs font-semibold uppercase">{{ app()->getLocale() }}</span>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 transition-transform duration-200"
                           :class="{'rotate-180': langOpen}"></i>
                    </button>

                    <div x-show="langOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 py-2 z-50 overflow-hidden">

                        <div class="px-4 pb-2 mb-1 border-b border-slate-100 dark:border-slate-700">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ __('app.language') }}</p>
                        </div>

                        @foreach(config('immo.supported_locales') as $code => $info)
                            <button onclick="setLocale('{{ $code }}')"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 transition-colors
                       {{ app()->getLocale() === $code
                           ? 'bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400'
                           : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
            <span class="fi fi-{{ $info['country_code'] }} fis rounded-sm flex-shrink-0"
                  style="width:24px; height:24px; background-size:cover;"></span>
                                <span class="flex flex-col items-start min-w-0">
                <span class="text-sm font-semibold leading-tight">{{ $info['native'] }}</span>
                <span class="text-xs opacity-50 leading-tight">{{ $info['name'] }}</span>
            </span>
                                @if(app()->getLocale() === $code)
                                    <i class="fa-solid fa-check ml-auto text-orange-500 text-xs flex-shrink-0"></i>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Theme --}}
                <div class="relative hidden sm:block" @click.away="themeOpen=false">
                    <button @click="themeOpen=!themeOpen"
                            :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                                ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                                : 'text-white/90 hover:bg-white/10'"
                            class="w-9 h-9 flex items-center justify-center rounded-lg transition-all">
                        <i class="fa-solid text-sm"
                           :class="{ 'fa-sun': theme==='light', 'fa-moon': theme==='dark', 'fa-circle-half-stroke': theme==='system' }"></i>
                    </button>
                    <div x-show="themeOpen" x-transition
                         class="absolute right-0 mt-2 w-40 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-1 z-50">
                        @foreach(['light'=>['fa-sun',__('app.theme_light')],'dark'=>['fa-moon',__('app.theme_dark')],'system'=>['fa-circle-half-stroke',__('app.theme_system')]] as $t=>[$ic,$lbl])
                            <button @click="theme='{{ $t }}'; setTheme('{{ $t }}'); themeOpen=false"
                                    class="w-full flex items-center gap-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <i class="fa-solid {{ $ic }} w-4 text-slate-400"></i> {{ $lbl }}
                                <i x-show="theme==='{{ $t }}'"
                                   class="fa-solid fa-check ml-auto text-orange-500 text-xs"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Auth --}}
                @auth
                    <div class="relative" @click.away="userOpen=false">
                        <button @click="userOpen=!userOpen"
                                class="flex items-center gap-2 rounded-full pl-1 pr-2 py-1 transition-all"
                                :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                                ? 'hover:bg-slate-100 dark:hover:bg-slate-800'
                                : 'hover:bg-white/10'">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}"
                                 class="w-8 h-8 rounded-full object-cover ring-2 ring-orange-400/60"/>
                            <span class="hidden sm:block text-sm font-medium max-w-[110px] truncate"
                                  :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                                  ? 'text-slate-700 dark:text-slate-200'
                                  : 'text-white'">
                            {{ auth()->user()->name }}
                        </span>
                            <i class="fa-solid fa-chevron-down text-[10px] opacity-60 hidden sm:block"
                               :class="(scrolled || !{{ $transparent ? 'true' : 'false' }}) ? 'text-slate-400' : 'text-white/70'"
                               :style="userOpen ? 'transform:rotate(180deg)' : ''"></i>
                        </button>
                        <div x-show="userOpen" x-transition
                             class="absolute right-0 mt-2 w-52 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 py-1 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-700">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            @foreach([
                                [route('dashboard'),               'fa-gauge',               __('app.dashboard')],
                                [route('properties.my-listings'),  'fa-list',                __('app.my_listings')],
                                [route('favorites'),               'fa-heart',               __('app.favorites')],
                            ] as [$href, $icon, $lbl])
                                <a href="{{ $href }}"
                                   class="flex items-center gap-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                    <i class="fa-solid {{ $icon }} w-4 text-slate-400"></i> {{ $lbl }}
                                </a>
                            @endforeach
                            <div class="border-t border-slate-100 dark:border-slate-700 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <i class="fa-solid fa-right-from-bracket w-4"></i> {{ __('app.logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                       ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                       : 'text-white/90 hover:bg-white/10'"
                       class="hidden sm:inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium transition-all">
                        {{ __('app.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm hidden sm:inline-flex">
                        {{ __('app.register') }}
                    </a>
                @endauth

                {{-- Mobile hamburger --}}
                <button @click="mobileMenu=!mobileMenu"
                        :class="(scrolled || !{{ $transparent ? 'true' : 'false' }})
                            ? 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                            : 'text-white/90 hover:bg-white/10'"
                        class="md:hidden w-9 h-9 flex items-center justify-center rounded-lg transition-all ml-1">
                    <i class="fa-solid text-base" :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileMenu"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 px-4 py-4 space-y-1 shadow-lg">

        @foreach([
            [route('properties.index', ['listing_type'=>'sale']),   'fa-house',          __('app.buy')],
            [route('properties.index', ['listing_type'=>'rental']), 'fa-key',            __('app.rent')],
            [route('properties.create'),                            'fa-tag',            __('app.sell')],
            [route('valuations.create'),                            'fa-calculator',     __('app.estimate')],
        ] as [$href, $icon, $lbl])
            <a href="{{ $href }}" @click="mobileMenu=false"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-medium transition-colors">
                <i class="fa-solid {{ $icon }} w-5 text-orange-500 text-center"></i> {{ $lbl }}
            </a>
        @endforeach

        <div class="pt-3 border-t border-slate-200 dark:border-slate-700 grid grid-cols-2 gap-2">
            <select onchange="setLocale(this.value)" class="select-field text-sm">
                @foreach(config('immo.supported_locales') as $code => $info)
                    <option value="{{ $code }}" {{ app()->getLocale()===$code ? 'selected' : '' }}>
                        {{ strtoupper($code) }} — {{ $info['native'] }}
                    </option>
                @endforeach
            </select>
            <select x-data onchange="setTheme(this.value)" class="select-field text-sm">
                <option value="light" :selected="theme==='light'">☀️ {{ __('app.theme_light') }}</option>
                <option value="dark" :selected="theme==='dark'">🌙 {{ __('app.theme_dark') }}</option>
                <option value="system" :selected="theme==='system'">⚙️ {{ __('app.theme_system') }}</option>
            </select>
        </div>

        @auth
            <div class="pt-2 border-t border-slate-200 dark:border-slate-700 space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                    <i class="fa-solid fa-gauge w-5 text-slate-400 text-center"></i> {{ __('app.dashboard') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 text-sm text-red-600 transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> {{ __('app.logout') }}
                    </button>
                </form>
            </div>
        @else
            <div class="pt-2 border-t border-slate-200 dark:border-slate-700 flex gap-2">
                <a href="{{ route('login') }}"
                   class="btn-secondary flex-1 text-center text-sm py-2.5">{{ __('app.login') }}</a>
                <a href="{{ route('register') }}"
                   class="btn-primary  flex-1 text-center text-sm py-2.5">{{ __('app.register') }}</a>
            </div>
        @endauth
    </div>
</header>