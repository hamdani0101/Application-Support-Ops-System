@extends('layouts.frontend')

@section('title', 'Register')

@section('content')
    <div class="row">
        <div class="col s12 m6 offset-m3">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Create an Account</span>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="input-field">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                            <label for="name" class="active">Username</label>
                        </div>

                        <div class="input-field">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                            <label for="email" class="active">Email</label>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required>
                            <label for="password" class="active">Password</label>
                        </div>

                        <div class="input-field">
                            <input id="password_confirmation" type="password" name="password_confirmation" required>
                            <label for="password_confirmation" class="active">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn teal">Register</button>
                    </form>

                    <p class="mt-4">
                        Already have an account? <a href="{{ route('login') }}">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
