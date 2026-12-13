@extends('layouts.frontend')

@section('title', 'Edit User')

@section('content')
    <div class="row">
        <div class="col s12 m8 offset-m2">
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Edit User</span>
                    <p class="grey-text">Update {{ $user->name }}'s account details and role.</p>

                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf
                        @method('PATCH')

                        <div class="input-field">
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
                            <label for="name" class="active">Name</label>
                        </div>

                        <div class="input-field">
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" required>
                            <label for="email" class="active">Email</label>
                        </div>

                        <div class="input-field">
                            <select id="role" name="role" class="browser-default" required>
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}" @selected((string) old('role', $user->role) === (string) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <label for="role" class="active select-label">Role</label>
                        </div>

                        <p class="grey-text">Leave the password fields blank to keep the current password.</p>

                        <div class="input-field">
                            <input id="password" type="password" name="password">
                            <label for="password" class="active">New Password</label>
                        </div>

                        <div class="input-field">
                            <input id="password_confirmation" type="password" name="password_confirmation">
                            <label for="password_confirmation" class="active">Confirm New Password</label>
                        </div>

                        <button type="submit" class="btn teal">Save Changes</button>
                        <a href="{{ route('users.index') }}" class="btn-flat">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
