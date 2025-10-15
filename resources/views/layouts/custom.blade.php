<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Hazard Test')</title>

    {{-- Vite load CSS --}}
    @vite(['resources/css/custom.css', 'resources/js/app.js'])
    {{-- Bootstrap 5 (agar card/row/form-control/table terlihat rapi) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>

    {{-- Sidebar --}}
    <aside class="sidebar">
        <h2>Admin HazardTest</h2>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}" 
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard</a></li>
            <li><a href="{{ url('/profile') }}" 
                class="{{ request()->is('profile') ? 'active' : '' }}">
                Profile</a></li>

            @if(auth()->user()->role === 'admin')
                <li><a href="{{ route('admin.videos.index') }}" 
                    class="{{ request()->routeIs('admin.videos.index') ? 'active' : '' }}">
                    Videos</a></li>
                <li><a href="{{ route('admin.videos.create') }}" 
                    class="{{ request()->routeIs('admin.videos.create') ? 'active' : '' }}">
                    Upload</a></li>
                <li><a href="{{ route('admin.users.index') }}" 
                    class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                    User Management</a></li>
            @endif
        </ul>

    </aside>

    {{-- Main Content --}}
    <div class="main">
        <div class="header">
            <h5>{{ auth()->user()->name }}</h5>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
