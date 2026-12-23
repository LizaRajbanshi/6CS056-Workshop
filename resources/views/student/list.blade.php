@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Manage student records and contact details.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                Create Student
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-sm"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <div class="flex gap-3">
                    <button type="button" id="student-previous" disabled class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Previous
                    </button>
                    <button type="button" id="student-next" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '{{ csrf_token() }}';
        const dataUrl = '{{ route('students.data') }}';
        const tableBody = document.querySelector('#student-table-body');
        const PER_PAGE = 10;

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td></tr>`;
            }

            const start = (data.current_page - 1) * PER_PAGE;
            let rows = '';

            data.students.forEach((student, i) => {
                rows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">${start + i + 1}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                                <a href="/students/${student.id}" class="text-sm font-medium text-blue-600 hover:underline">View</a>
                                <a href="/students/${student.id}/edit" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });
            return rows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage >= lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value.trim();
            const params = new URLSearchParams({ search: search, page: page });

            // Cancel the previous request and start a new one.
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`${dataUrl}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                tableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always starting from page 1.
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentTimeout);
            studentTimeout = setTimeout(function () {
                loadStudents(1);
            }, 400);
        });
    </script>
@endsection
