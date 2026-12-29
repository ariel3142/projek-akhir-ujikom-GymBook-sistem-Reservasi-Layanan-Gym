@extends('layouts.admin')

@section('title', 'Tambah Layanan Gym — Admin GymBook')
@section('page_title', 'Tambah Layanan Baru')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.services.index') }}" class="text-sm text-muted">&larr; Kembali ke Daftar Layanan</a>
</div>

<div class="card" style="max-width:860px;">
    <div class="card-body">
        <h2 style="font-size:20px; margin-bottom:20px;">Formulir Tambah Layanan Gym</h2>

        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin.services._form')

            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:24px;">
                <button type="submit" class="btn btn-primary btn-lg">Simpan Layanan</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
