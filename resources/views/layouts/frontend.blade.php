<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'APSOS - Sistem Ticketing & Support')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="{{ asset('css/apsos.css') }}">
    @yield('extra_css')
</head>
<body class="@yield('body_class')">
    <header class="site-header">
        <div class="nav-wrap">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" width="32" height="32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="lg" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#14b8a6"/>
                                <stop offset="100%" stop-color="#0d9488"/>
                            </linearGradient>
                        </defs>
                        <rect width="32" height="32" rx="9" fill="url(#lg)"/>
                        <path d="M9 21.5L13.2 10.5H15.1L19.3 21.5H17.2L16.2 18.8H12.1L11.1 21.5H9Z" fill="white" fill-opacity="0.95"/>
                        <path d="M12.7 17.2H15.6L14.15 13.1L12.7 17.2Z" fill="#0d9488"/>
                        <circle cx="22.2" cy="19.2" r="2.3" fill="white" fill-opacity="0.9"/>
                    </svg>
                </span>
                <span class="brand-name">APSOS</span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Buka menu">
                <span></span><span></span><span></span>
            </button>

            <nav class="nav-menu">
                <ul class="nav-links">
                    @auth
                        <li><a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.index') ? 'is-active' : '' }}">Tickets</a></li>
                        <li><a href="{{ route('tickets.create') }}" class="nav-link {{ request()->routeIs('tickets.create') ? 'is-active' : '' }}">Lapor Masalah</a></li>
                        @if (auth()->user()->isOps())
                            <li><a href="{{ route('status.index') }}" class="nav-link {{ request()->routeIs('status.*') ? 'is-active' : '' }}">Status</a></li>
                            <li><a href="{{ route('logs.index') }}" class="nav-link {{ request()->routeIs('logs.*') ? 'is-active' : '' }}">Logs</a></li>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <li><a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">Users</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('home') }}#fitur" class="nav-link">Fitur</a></li>
                        <li><a href="{{ route('home') }}#cara-kerja" class="nav-link">Cara Kerja</a></li>
                    @endauth
                </ul>

                <div class="nav-actions">
                    @auth
                        <div class="nav-user">
                            <span class="nav-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="nav-user-meta">
                                <span class="nav-user-name">{{ auth()->user()->name }}</span>
                                <span class="role-tag role-tag-{{ strtolower(auth()->user()->roleLabel()) }}">{{ auth()->user()->roleLabel() }}</span>
                            </span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="btn-nav btn-nav-ghost">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-nav btn-nav-ghost">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-nav btn-nav-primary">Daftar Gratis</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <div class="container app-content">
            @if (session('success'))
                <div class="flash-message flash-success">
                    <span class="material-icons-round flash-icon">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flash-message flash-error">
                    <span class="material-icons-round flash-icon">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="flash-message flash-error">
                    <span class="material-icons-round flash-icon">error</span>
                    <div>
                        <ul class="validation-errors">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <span class="brand-name">APSOS</span>
                <p class="footer-tagline">Sistem pelaporan dan penanganan masalah yang rapi, cepat, dan transparan.</p>
            </div>
            <div class="footer-meta">
                <p>&copy; {{ date('Y') }} APSOS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="{{ asset('js/apsos.js') }}"></script>
    @yield('extra_script')
</body>
</html>
