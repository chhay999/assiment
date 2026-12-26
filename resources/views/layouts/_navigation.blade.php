<nav class="navbar navbar-expand-lg bg-dark navbar-dark p-3 p-lg-0">
    <a href="{{ route('pages.home') }}" class="navbar-brand d-block d-lg-none">
        <h1 class="m-0 text-primary text-uppercase">Hotelier</h1>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
        <div class="navbar-nav mr-auto py-0">
            <a href="{{ route('pages.home') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('pages.home')])>Home</a>
            <a href="{{ route('pages.about') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('pages.about')])>About</a>
            <a href="{{ route('pages.services') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('pages.services')])>Services</a>
            <a href="{{ route('pages.room_index') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('pages.room_*')])>Rooms</a>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                <div class="dropdown-menu rounded-0 m-0">
                    <a href="{{ route('categories.index') }}" class="dropdown-item">Categories</a>
                </div>
            </div>
            <a href="{{ route('pages.contact_form') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('pages.contact_form')])>Contact</a>
        </div>
        <div class="navbar-nav py-0 pe-lg-4">
            @guest
            <a href="{{ route('login') }}" @class(['nav-item nav-link', 'active' => request()->routeIs('login')])>Login</a>
            <a href="{{ route('register') }}" @class(['nav-item nav-link me-0', 'active' => request()->routeIs('register')])>Register</a>
            @else
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle me-0" data-bs-toggle="dropdown"><i class="fa fa-user text-primary me-2"></i>{{ Str::limit(auth()->user()->name, 18) }}</a>
                <div class="dropdown-menu dropdown-menu-end rounded-0 m-0">
                    <h6 class="dropdown-header">{{ auth()->user()->role->label() }}</h6>
                    @if (auth()->user()->isCustomer())
                    <a href="{{ route('bookings.index') }}" class="dropdown-item">My Bookings</a>
                    @endif
                    @if (auth()->user()->isPropertyOwner())
                    <a href="{{ route('backend.bookings.requests') }}" class="dropdown-item">Booking Requests</a>
                    <a href="{{ route('backend.bookings.history') }}" class="dropdown-item">Booking History</a>
                    <a href="{{ route('properties.index') }}" class="dropdown-item">My Properties</a>
                    <a href="{{ route('rooms.index') }}" class="dropdown-item">My Rooms</a>
                    @endif
                    @if (auth()->user()->isAdmin())
                    <a href="{{ route('backend.bookings.index') }}" class="dropdown-item">All Bookings</a>
                    <a href="{{ route('users.index') }}" class="dropdown-item">Users &amp; Roles</a>
                    <a href="{{ route('properties.index') }}" class="dropdown-item">Properties</a>
                    <a href="{{ route('rooms.index') }}" class="dropdown-item">Rooms</a>
                    <a href="{{ route('room-types.index') }}" class="dropdown-item">Room Types</a>
                    <a href="{{ route('services.index') }}" class="dropdown-item">Services</a>
                    @endif
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </div>
            </div>
            @endguest
        </div>
    </div>
</nav>
