<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-gray-500">View, search and manage your courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mt-6 mb-4 md:max-w-sm">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" id="course-search" placeholder="Search by course name...">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[800px] text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                    <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $course->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-blue-300 px-3 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const csrfToken = "{{ csrf_token() }}";
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            // Cancel the previous request that may still be running
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose
                }
                console.error(error);
                courseResults.innerHTML =
                    `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Something went wrong while searching. Please try again.</td></tr>`;
            }
        }

        // Debounced input listener
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 400);
        });

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.name)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${course.duration} weeks</td>
                <td class="px-4 py-3 whitespace-nowrap">${fee}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${Number(course.is_active) ? 'Yes' : 'No'}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex items-center gap-2">
                        <a href="/courses/${course.id}" class="rounded-md border border-gray-300 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-md border border-blue-300 px-3 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-sm font-medium text-white cursor-pointer hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>`;
        }
    </script>
</x-layouts.app>