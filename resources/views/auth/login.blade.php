@extends('layouts.app')

@section('title', 'Masuk — GymBook')

@section('content')
<div class="container auth-wrapper">
    <div class="auth-card">
        <h1 style="font-size:26px; font-weight:800;">Masuk ke GymBook</h1>
        <p class="text-muted mt-1 text-sm">Gunakan akun Member atau Administrator Anda untuk melanjutkan.</p>

        <form method="POST" action="{{ route('login.post') }}" class="mt-4">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com"
                       required
                       autofocus>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan kata sandi"
                       required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat sesi saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk</button>
        </form>

        <p class="text-sm text-muted mt-4" style="text-align:center;">
            Belum memiliki akun Member?
            <a href="{{ route('register') }}" class="text-primary font-semibold">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
