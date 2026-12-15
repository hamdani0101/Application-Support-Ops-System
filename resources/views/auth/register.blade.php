@extends('layouts.frontend')

@section('title', 'Daftar - APSOS')

@section('content')
    <div class="row" style="margin-top: 24px;">
        <div class="col s12 m8 offset-m2 l5 offset-l3">
            <div class="card" style="margin-top: 10px;">
                <div class="card-content" style="padding: 32px 28px;">
                    <div style="margin-bottom: 24px;">
                        <p class="eyebrow"><span class="eyebrow-dot"></span>Mulai gunakan APSOS</p>
                        <span class="card-title" style="font-size: 1.7rem; margin-bottom: 6px;">Buat akun baru</span>
                        <p class="muted">Daftar untuk mulai melaporkan dan memantau masalah.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="input-field">
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama pengguna">
                            <label for="name" class="active">Username</label>
                        </div>

                        <div class="input-field">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@contoh.com">
                            <label for="email" class="active">Email</label>
                        </div>

                        <div class="input-field">
                            <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter">
                            <label for="password" class="active">Password</label>
                        </div>

                        <div class="input-field">
                            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password">
                            <label for="password_confirmation" class="active">Konfirmasi Password</label>
                        </div>

                        <button type="submit" class="btn-brand waves-effect waves-light" style="width:100%; justify-content:center; border:none; margin-top: 6px;">Daftar</button>
                    </form>

                    <p class="mt-4" style="text-align:center; color:#6a7d8e; margin-bottom:0;">
                        Sudah punya akun? <a href="{{ route('login') }}" style="font-weight:700;">Masuk</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
