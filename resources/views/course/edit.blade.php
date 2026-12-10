<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-8">
            @csrf
            @method('PUT')
            @include('course._form')

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white cursor-pointer hover:bg-blue-700">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>