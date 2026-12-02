@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="page-head">
        <div>
            <h1>Daftar akun siswa</h1>
            <p>Buat akun untuk mengirim dan memantau pengaduan.</p>
        </div>
    </div>

    <div class="form-card form-narrow">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                </div>

                <div class="field">
                    <label for="nis">NIS</label>
                    <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required>
                </div>

                <div class="field full">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </div>

                <div class="field">
                    <label for="rombel">Rombel <span class="field-hint">(opsional)</span></label>
                    <input id="rombel" type="text" name="rombel" value="{{ old('rombel') }}">
                </div>

                <div class="field">
                    <label for="rayon">Rayon <span class="field-hint">(opsional)</span></label>
                    <input id="rayon" type="text" name="rayon" value="{{ old('rayon') }}">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
                </div>

                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Buat akun</button>
                <a href="{{ route('login') }}" class="link">Sudah punya akun?</a>
            </div>
        </form>
    </div>
@endsection
