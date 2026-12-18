@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>
    <br><br>

    <div>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." style="max-width:320px">
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top:16px; display:flex; align-items:center; gap:12px;">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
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
                return `<tr><td colspan="5">No students found.</td></tr>`;
            }

            const start = (data.current_page - 1) * PER_PAGE;
            let rows = '';

            data.students.forEach((student, i) => {
                rows += `
                    <tr>
                        <td>${start + i + 1}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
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
                    '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';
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