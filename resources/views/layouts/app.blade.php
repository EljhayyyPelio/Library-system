<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "Pelio's Library System") · Pelio's Library System</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        // apply the saved theme before the page paints (no white flash)
        document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light';
    </script>
</head>

<body>
    <header class="topbar">
        <nav class="container">
            <ul>
                <li>
                    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="brand">
                        <span class="brand-logo">📚</span> Pelio's Library System
                    </a>
                </li>
            </ul>
            @auth
                <ul>
                    <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                            href="{{ route('books.index') }}">Books</a></li>
                    <li><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                            href="{{ route('categories.index') }}">Categories</a></li>
                </ul>
            @endauth
            <ul>
                <li><button type="button" class="btn-ghost" id="theme-toggle" title="Switch light / dark">🌙</button></li>
                @auth
                    <li class="user-chip">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}
                            <span class="badge-role">{{ auth()->user()->role }}</span></span>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0">
                            @csrf
                            <button type="submit" class="btn-ghost">Sign out</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="nav-link">Sign in</a></li>
                    <li><a href="{{ route('register') }}" role="button" class="btn-primary-grad btn-sm">Register</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <article role="alert" class="alert-success">✅ {{ session('success') }}</article>
        @endif
        @yield('content')
    </main>

    <footer class="site">Pelio's Library System · IT 373 · built with Laravel</footer>

    <script>
        const toggle = document.getElementById('theme-toggle');
        const paint = () => toggle.textContent = document.documentElement.dataset.theme === 'dark' ? '☀️' : '🌙';
        paint();
        toggle.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            localStorage.setItem('theme', next);
            paint();
        });
    </script>
    @stack('scripts')
</body>

</html>
