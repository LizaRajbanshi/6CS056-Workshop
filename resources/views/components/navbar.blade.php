@auth
    <aside class="sidebar">
        <div class="brand">
            Training Institute
            <small>Student &amp; Course Management</small>
        </div>

        <div class="links">
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
        </div>

        <div class="user">
            {{ auth()->user()->name }}
            <span>{{ auth()->user()->role }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        </div>
    </aside>
@endauth

@guest
    <header class="topbar">
        <span class="brand">Training Institute</span>
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    </header>
@endguest