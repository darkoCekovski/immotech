<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" id="html-root">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', config('app.name')) — ImmoTech</title>
    <meta name="description" content="@yield('meta_description', __('app.tagline'))"/>
    <link rel="icon"
          href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏠</text></svg>"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css"/>
    @livewireStyles

    {{-- Apply theme before paint to prevent flash --}}
    <script>
        (function () {
            const t = localStorage.getItem('immotech_theme') || 'system';
            const dark = t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>
</head>
<body class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col">

{{-- Header component — transparent only on home page --}}
<x-layout.header :transparent="request()->routeIs('home')"/>

{{-- Flash message --}}
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="fixed top-20 right-4 z-50 bg-green-500 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 max-w-sm">
        <i class="fa-solid fa-check-circle flex-shrink-0"></i>
        <span class="text-sm">{{ session('success') }}</span>
        <button @click="show = false" class="ml-auto opacity-70 hover:opacity-100 flex-shrink-0">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-20 right-4 z-50 bg-red-500 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 max-w-sm">
        <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
        <span class="text-sm">{{ session('error') }}</span>
        <button @click="show = false" class="ml-auto opacity-70 hover:opacity-100 flex-shrink-0">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

{{-- Main content
     Home page: no top padding (hero fills full viewport behind transparent header)
     All other pages: pt-16 to push content below the fixed header --}}
<main class="flex-1 {{ request()->routeIs('home') ? '' : 'pt-16' }}">
    @yield('content')
</main>

{{-- Footer component --}}
<x-layout.footer/>

@livewireScripts
</body>
</html>