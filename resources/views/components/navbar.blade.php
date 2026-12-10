<nav class="flex flex-col items-center gap-3 bg-gray-900 px-4 py-3 text-white md:flex-row md:justify-between md:px-8">
    <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

    <div class="flex flex-wrap items-center justify-center gap-2">
        @guest
            <a href="{{ route('register') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-blue-600 hover:bg-blue-600' : '' }}">Register</a>
            <a href="{{ route('login') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-blue-600 hover:bg-blue-600' : '' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-blue-600 hover:bg-blue-600' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-blue-600 hover:bg-blue-600' : '' }}">Students</a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 cursor-pointer">Log Out</button>
            </form>
        @endauth
    </div>
</nav>