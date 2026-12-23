@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-sm text-gray-600">Update the student details.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input label="Name" name="name" :value="old('name', $student->name)" />
            <x-form-input label="Email" name="email" type="email" :value="old('email', $student->email)" />
            <x-form-input label="Phone" name="phone" :value="old('phone', $student->phone)" />
            <x-form-textarea label="Address" name="address" :value="old('address', $student->address)" rows="3" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" :value="old('date_of_birth', $student->date_of_birth?->format('Y-m-d'))" />

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
