<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-gray-500">View, search and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Student</a>
    </div>

    <div class="mt-6 mb-4 md:max-w-sm">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" id="student-search" placeholder="Search by name or email...">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" class="divide-y divide-gray-200">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-center gap-3 md:justify-end">
        <button type="button" id="student-previous" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        const csrfToken = "{{ csrf_token() }}";
        const studentTableBody = document.querySelector('#student-table-body');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value.trim();

            const params = new URLSearchParams({ page: page });
            if (search !== '') {
                params.set('search', search);
            }

            // Abort the previous request, then create a new controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                studentTableBody.innerHTML =
                    `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Failed to load students. Please try again.</td></tr>`;
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>`;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/students/${student.id}" class="rounded-md border border-gray-300 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="/students/${student.id}/edit" class="rounded-md border border-blue-300 px-3 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-sm font-medium text-white cursor-pointer hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>`;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Initial load
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search - always restarts from page 1
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 400);
        });
    </script>
</x-layouts.app>