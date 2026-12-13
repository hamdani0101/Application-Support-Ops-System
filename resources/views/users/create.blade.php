@extends('layouts.frontend')

@section('title', 'Add User')

@section('content')
    <div class="row">
        <div class="col s12 m8 offset-m2">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Add User</span>
                    <p class="grey-text">Create a new account and choose its role.</p>

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        <div class="input-field">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required>
                            <label for="name" class="active">Name</label>
                        </div>

                        <div class="input-field">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" required>
                            <label for="email" class="active">Email</label>
                        </div>

                        <div class="input-field">
                            <select id="role" name="role" class="browser-default" required>
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}" @selected((string) old('role', \App\Models\User::ROLE_USER) === (string) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <label for="role" class="active select-label">Role</label>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required>
                            <label for="password" class="active">Password</label>
                        </div>

                        <div class="input-field">
                            <input id="password_confirmation" type="password" name="password_confirmation" required>
                            <label for="password_confirmation" class="active">Confirm Password</label>
                        </div>

                        <button type="submit" class="btn teal">Create User</button>
                        <a href="{{ route('users.index') }}" class="btn-flat">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
