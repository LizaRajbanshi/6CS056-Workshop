<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="text-lg font-semibold tracking-tight text-white">
                Training Institute
            </a>
        </div>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Students
                </a>

                <div class="flex flex-col gap-2 border-t border-gray-700 pt-2 md:ml-2 md:flex-row md:items-center md:gap-3 md:border-t-0 md:pt-0">
                    <span class="px-1 text-sm text-gray-300">
                        {{ auth()->user()->name }}
                        <span class="text-gray-400">({{ auth()->user()->role }})</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-200 hover:bg-gray-700 sm:w-auto">
                            Log Out
                        </button>
                    </form>
                </div>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
