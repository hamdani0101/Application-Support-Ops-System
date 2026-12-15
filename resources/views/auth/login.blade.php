@extends('layouts.frontend')

@section('title', 'Masuk - APSOS')

@section('content')
    <div class="row" style="margin-top: 24px;">
        <div class="col s12 m8 offset-m2 l5 offset-l3">
            <div class="card" style="margin-top: 10px;">
                <div class="card-content" style="padding: 32px 28px;">
                    <div style="margin-bottom: 24px;">
                        <p class="eyebrow"><span class="eyebrow-dot"></span>Selamat datang kembali</p>
                        <span class="card-title" style="font-size: 1.7rem; margin-bottom: 6px;">Masuk ke APSOS</span>
                        <p class="muted">Akses tiket dan pantau penanganan masalah Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="input-field">
                            <input id="account" type="text" name="account" value="{{ old('account') }}" required autofocus placeholder="username atau email">
                            <label for="account" class="active">Username atau Email</label>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required placeholder="Masukkan password">
                            <label for="password" class="active">Password</label>
                        </div>

                        <p style="margin: 8px 0 22px;">
                            <label>
                                <input type="checkbox" name="remember_me" value="1" {{ old('remember_me') ? 'checked' : '' }}>
                                <span>Ingat saya</span>
                            </label>
                        </p>

                        <button type="submit" class="btn-brand waves-effect waves-light" style="width:100%; justify-content:center; border:none;">Masuk</button>
                    </form>

                    <p class="mt-4" style="text-align:center; color:#6a7d8e; margin-bottom:0;">
                        Belum punya akun? <a href="{{ route('register') }}" style="font-weight:700;">Daftar</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
