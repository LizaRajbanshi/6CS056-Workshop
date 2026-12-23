@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex justify-center py-8">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">Login</h1>
                <p class="mt-1 text-sm text-gray-600">Sign in to manage courses and students.</p>
            </div>

            @include('partials.errors')

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input label="Email" name="email" type="email" :value="old('email')" />
                <x-form-input label="Password" name="password" type="password" />

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Login
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
            </p>
        </div>
    </div>
@endsection
