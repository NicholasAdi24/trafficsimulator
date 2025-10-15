<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HazardTest</title>
    @vite(['resources/css/user.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="user-navbar shadow">
        <div class="nav-left">
            <a href="{{ route('user.dashboard') }}" class="nav-logo">Dashboard</a>
        </div>
        <div class="nav-right">
            <span class="nav-username">Hi, {{ Auth::user()->name ?? 'User' }}</span>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="user-content container mt-4">
        @yield('content')
    </main>
</body>
</html>
