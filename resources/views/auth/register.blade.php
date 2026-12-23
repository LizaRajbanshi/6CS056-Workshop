@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="flex justify-center py-8">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">Register</h1>
                <p class="mt-1 text-sm text-gray-600">Create an account to access the training system.</p>
            </div>

            @include('partials.errors')

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input label="Name" name="name" :value="old('name')" />
                <x-form-input label="Email" name="email" type="email" :value="old('email')" />
                <x-form-input label="Password" name="password" type="password" />
                <x-form-input label="Confirm Password" name="password_confirmation" type="password" />

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Register
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
            </p>
        </div>
    </div>
@endsection
