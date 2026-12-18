@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>
    <br><br>

    <div>
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." style="max-width:320px">
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Duration (weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            {{-- Courses will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="course-pagination" style="margin-top:16px; display:flex; align-items:center; gap:12px;">
        <button type="button" id="course-previous" disabled>Previous</button>
        <span id="course-page">Page 1</span>
        <button type="button" id="course-next">Next</button>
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
                <tr>
                    <td>${number}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
                    courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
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
                    '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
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