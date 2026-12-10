<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-8">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white cursor-pointer hover:bg-blue-700">Create Student</button>
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>