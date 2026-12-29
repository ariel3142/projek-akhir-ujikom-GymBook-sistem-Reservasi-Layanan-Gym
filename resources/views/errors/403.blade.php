@extends('layouts.app')

@section('title', '403 Akses Ditolak — GymBook')

@section('content')
<div class="container auth-wrapper">
    <div class="auth-card" style="text-align:center;">
        <div class="badge badge-cancelled" style="font-size:13px; padding:6px 14px;">Error 403</div>
        <h1 class="mt-3" style="font-size:28px;">Akses Ditolak</h1>
        <p class="text-muted mt-2">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
        </p>
        <div class="mt-4" style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
            <a href="{{ route('services.index') }}" class="btn btn-outline">Lihat Layanan</a>
        </div>
    </div>
</div>
@endsection
