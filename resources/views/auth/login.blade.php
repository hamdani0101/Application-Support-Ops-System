@extends('layouts.frontend')

@section('title', 'Login')

@section('content')
    <div class="row">
        <div class="col s12 m6 offset-m3">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Login</span>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="input-field">
                            <input id="account" type="text" name="account" value="{{ old('account') }}" required autofocus>
                            <label for="account" class="active">Username or Email</label>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required>
                            <label for="password" class="active">Password</label>
                        </div>

                        <p>
                            <label>
                                <input type="checkbox" name="remember_me" value="1">
                                <span>Remember me</span>
                            </label>
                        </p>

                        <button type="submit" class="btn teal">Login</button>
                    </form>

                    <p class="mt-4">
                        No account yet? <a href="{{ route('register') }}">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
