@extends('layouts.app')
@section('title', __('app.edit'))

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('properties.my-listings') }}" class="btn-ghost p-2 rounded-xl">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                {{ __('app.edit') }}: <span class="text-orange-500">{{ $property->title }}</span>
            </h1>
        </div>

        <div class="card p-6 sm:p-8">
            @include('properties._form', [
                'action'   => route('properties.update', $property),
                'method'   => 'PUT',
                'property' => $property,
            ])
        </div>
    </div>
@endsection