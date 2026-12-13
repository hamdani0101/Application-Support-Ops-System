<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'APSOS')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="{{ asset('css/apsos.css') }}">
    @yield('extra_css')
</head>
<body>
    <nav>
        <div class="nav-wrapper">
            <a href="{{ route('home') }}" class="brand-logo">APSOS</a>
            <ul class="right">
                @auth
                    <li><a href="{{ route('tickets.index') }}">Tickets</a></li>
                    <li><a href="{{ route('tickets.create') }}">Report a Problem</a></li>
                    @if (auth()->user()->isOps())
                        <li><a href="{{ route('status.index') }}">Status</a></li>
                        <li><a href="{{ route('logs.index') }}">Logs</a></li>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <li><a href="{{ route('users.index') }}">Users</a></li>
                    @endif
                    <li>
                        <span class="nav-user">
                            {{ auth()->user()->name }}
                            <span class="role-tag">{{ auth()->user()->roleLabel() }}</span>
                        </span>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="btn-flat white-text">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <main class="container app-content">
        @if (session('success'))
            <div class="card-panel green lighten-4 green-text text-darken-3 flash-message">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="card-panel red lighten-4 red-text text-darken-3 flash-message">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="card-panel red lighten-4 red-text text-darken-3 flash-message">
                <ul class="validation-errors">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script src="{{ asset('js/apsos.js') }}"></script>
    @yield('extra_script')
</body>
</html>
