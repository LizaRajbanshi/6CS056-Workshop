@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Student Details</h1>
                <p class="mt-1 text-sm text-gray-600">View the information for this student.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                    Back
                </a>
                <a href="{{ route('students.edit', $student) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                    Edit Student
                </a>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->address }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Date of Birth</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Age</dt>
                    <dd class="text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
