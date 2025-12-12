<!DOCTYPE html>
<html>
<head>
    <title>Technician Service System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">TechService</a>

        <ul class="navbar-nav ms-auto">
            @auth
             @if (auth()->user()->role === 'user')
                <li class="nav-item"><a href="/" class="nav-link">Dashboard</a></li>
             @else
                <li class="nav-item"><a href="/technician/dashboard" class="nav-link">Dashboard</a></li>
             @endif
                <li class="nav-item">
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="btn btn-link nav-link">Logout</button>
                    </form>
                </li>
            @endauth

            @guest
                <li class="nav-item"><a href="/login" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="/register" class="nav-link">Register</a></li>
            @endguest
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
