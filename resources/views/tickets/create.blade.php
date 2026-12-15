@extends('layouts.frontend')

@section('title', 'Lapor Masalah')

@section('content')
    <div class="row" style="margin-top: 10px;">
        <div class="col s12 m8 offset-m2 l6 offset-l3">
            <div class="page-heading" style="margin-bottom: 18px;">
                <div class="page-heading-left">
                    <p class="eyebrow"><span class="eyebrow-dot"></span>Tiket baru</p>
                    <h1 class="page-title">Lapor Masalah</h1>
                    <p class="page-subtitle">Jelaskan kendala yang Anda alami. Tim ops akan meninjau dan menindaklanjutinya.</p>
                </div>
            </div>

            <div class="card">
                <div class="card-content" style="padding: 28px;">
                    <form method="POST" action="{{ route('tickets.store') }}">
                        @csrf

                        <div class="input-field">
                            <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="255" required placeholder="Contoh: Printer lantai 2 tidak bisa mencetak">
                            <label for="title" class="active">Judul masalah</label>
                        </div>

                        <div class="input-field">
                            <textarea id="description" name="description" class="materialize-textarea" required placeholder="Jelaskan apa yang terjadi, kapan mulai terjadi, dan dampaknya...">{{ old('description') }}</textarea>
                            <label for="description" class="active">Deskripsi</label>
                        </div>

                        <div class="input-field" style="margin-bottom: 28px;">
                            <label for="priority" class="active select-label">Prioritas</label>
                            <select id="priority" name="priority" class="browser-default" required>
                                @foreach ($priorities as $value => $label)
                                    <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <button type="submit" class="btn-brand waves-effect waves-light" style="border:none;">Kirim Tiket</button>
                            <a href="{{ route('tickets.index') }}" class="btn-flat">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
