@extends('layouts.app')
@section('title', __('app.register'))
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-orange-50 dark:from-slate-900 dark:to-slate-800 flex items-center justify-center py-12 px-4">
<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-6">
            <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white font-bold">IT</div>
            <span class="text-2xl font-bold">Immo<span class="text-orange-500">Tech</span></span>
        </a>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ __('app.register') }}</h1>
        <p class="text-slate-500 mt-1">Create your free account today.</p>
    </div>
    <div class="card p-8">
        @if($errors->any())
        <div class="bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-xl p-3 mb-4 text-sm">
            {{ $errors->first() }}
        </div>
        @endif
        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-field" placeholder="John Doe"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="you@example.com"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Password</label>
                <input type="password" name="password" required class="input-field" placeholder="At least 8 characters"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="input-field" placeholder="Repeat password"/>
            </div>
            <button type="submit" class="btn-primary w-full py-3 text-base">Create Account</button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-orange-600 hover:underline font-medium">{{ __('app.login') }}</a>
        </p>
    </div>
</div>
</div>
@endsection
