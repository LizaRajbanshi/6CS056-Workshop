@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-600">Update the course details.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input label="Name" name="name" :value="old('name', $course->name)" />

            <x-form-textarea label="Description" name="description" :value="old('description', $course->description)" rows="4" />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" :value="old('duration', $course->duration)" />
                <x-form-input label="Fee" name="fee" type="number" step="0.01" min="0" :value="old('fee', $course->fee)" />
            </div>

            <x-form-select label="Difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </x-form-select>

            <div>
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                    Currently provided (active)
                </label>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                    Update Course
                </button>
                <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
