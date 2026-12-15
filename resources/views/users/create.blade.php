@extends('layouts.frontend')

@section('title', 'Tambah User')

@section('content')
    <div class="row" style="margin-top: 10px;">
        <div class="col s12 m8 offset-m2 l6 offset-l3">
            <div class="page-heading" style="margin-bottom: 18px;">
                <div class="page-heading-left">
                    <p class="eyebrow"><span class="eyebrow-dot"></span>Administrasi</p>
                    <h1 class="page-title">Tambah User</h1>
                    <p class="page-subtitle">Buat akun baru dan tentukan perannya.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-content" style="padding: 28px;">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        <div class="input-field">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required>
                            <label for="name" class="active">Nama</label>
                        </div>

                        <div class="input-field">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" required>
                            <label for="email" class="active">Email</label>
                        </div>

                        <div class="input-field">
                            <label for="role" class="active select-label">Peran</label>
                            <select id="role" name="role" class="browser-default" required>
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}" @selected((string) old('role', \App\Models\User::ROLE_USER) === (string) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required>
                            <label for="password" class="active">Password</label>
                        </div>

                        <div class="input-field">
                            <input id="password_confirmation" type="password" name="password_confirmation" required>
                            <label for="password_confirmation" class="active">Konfirmasi Password</label>
                        </div>

                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <button type="submit" class="btn-brand waves-effect waves-light" style="border:none;">Buat User</button>
                            <a href="{{ route('users.index') }}" class="btn-flat">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
