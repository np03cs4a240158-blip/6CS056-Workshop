<x-layouts.app title="Courses">
    <style>
        .search-box {
            margin: 24px 0 16px;
        }
        .search-box label {
            display: block;
            margin-bottom: 6px;
        }
    </style>

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Duration</th><th>Fee</th>
                <th>Difficulty</th><th>Active</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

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
                    courseResults.innerHTML = `<tr><td colspan="7">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose
                }
                console.error(error);
                courseResults.innerHTML =
                    `<tr><td colspan="7">Something went wrong while searching. Please try again.</td></tr>`;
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
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${course.duration} weeks</td>
                <td>${fee}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${Number(course.is_active) ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>`;
        }
    </script>
</x-layouts.app>