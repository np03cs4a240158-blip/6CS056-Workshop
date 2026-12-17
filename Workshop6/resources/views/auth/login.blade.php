<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-8">
        <h1 class="mb-6 text-center text-2xl font-bold text-gray-900 md:text-3xl">Login</h1>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <button type="submit" class="mt-2 w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700">Login</button>
            <a href="{{ route('register') }}" class="mt-4 block text-center text-sm text-blue-600 hover:underline">Create an account</a>
        </form>
    </div>
</x-layouts.app>