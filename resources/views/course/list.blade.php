@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Manage the courses offered by the training institute.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                Create Course
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-sm"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Duration (weeks)</th>
                            <th class="px-4 py-3">Fee</th>
                            <th class="px-4 py-3">Difficulty</th>
                            <th class="px-4 py-3">Active</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-200">
                        {{-- Courses will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="course-pagination" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <span id="course-page" class="text-sm text-gray-600">Page 1</span>
                <div class="flex gap-3">
                    <button type="button" id="course-previous" disabled class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Previous
                    </button>
                    <button type="button" id="course-next" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = '{{ csrf_token() }}';
        const searchUrl = "{{ route('courses.search') }}";
        const PER_PAGE = 10;

        let currentCoursePage = 1;
        let lastCoursePage = 1;
        let courseController = null;
        let searchTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course, number) {
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">${number}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-700">${course.duration}</td>
                    <td class="px-4 py-3 text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-2 whitespace-nowrap">
                            <a href="/courses/${course.id}" class="text-sm font-medium text-blue-600 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function updateCoursePagination(currentPage, lastPage) {
            document.querySelector('#course-previous').disabled = currentPage === 1;
            document.querySelector('#course-next').disabled = currentPage >= lastPage;
            document.querySelector('#course-page').textContent = `Page ${currentPage}`;
        }

        async function searchCourses(page = 1) {
            const search = searchInput.value.trim();
            const params = new URLSearchParams({ search: search, page: page });

            // Cancel the previous request, if it is still running.
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            try {
                const response = await fetch(`${searchUrl}?${params}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const data = await response.json();

                if (data.courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                } else {
                    const start = (data.current_page - 1) * PER_PAGE;
                    courseResults.innerHTML = data.courses
                        .map((course, i) => buildTableRow(course, start + i + 1))
                        .join('');
                }

                currentCoursePage = data.current_page;
                lastCoursePage = data.last_page;
                updateCoursePagination(currentCoursePage, lastCoursePage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose, not an error
                }
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            searchCourses(1);
        });

        document.querySelector('#course-next').addEventListener('click', function () {
            if (currentCoursePage < lastCoursePage) {
                searchCourses(currentCoursePage + 1);
            }
        });

        document.querySelector('#course-previous').addEventListener('click', function () {
            if (currentCoursePage > 1) {
                searchCourses(currentCoursePage - 1);
            }
        });

        // Debounce: wait 400 ms after the user stops typing, then start from page 1.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                searchCourses(1);
            }, 400);
        });
    </script>
@endsection
