@extends('layouts.app')

@section('title', 'Daftar Member — GymBook')

@section('content')
<div class="container auth-wrapper">
    <div class="auth-card">
        <h1 style="font-size:26px; font-weight:800;">Daftar Akun Member</h1>
        <p class="text-muted mt-1 text-sm">Buat akun gratis untuk memesan kelas olahraga, personal trainer, dan fasilitas gym.</p>

        <form method="POST" action="{{ route('register.post') }}" class="mt-4">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Contoh: Andi Wijaya"
                       required
                       autofocus>
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com"
                       required>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Nomor Telepon / WhatsApp <span class="text-muted">(opsional)</span></label>
                <input type="text"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       class="form-control @error('phone') is-invalid @enderror"
                       placeholder="0812xxxxxxxx">
                @error('phone')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter"
                       required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi kata sandi"
                       required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Buat Akun Member</button>
        </form>

        <p class="text-sm text-muted mt-4" style="text-align:center;">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-primary font-semibold">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
