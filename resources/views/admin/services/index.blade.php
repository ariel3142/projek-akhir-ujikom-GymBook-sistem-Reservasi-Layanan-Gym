@extends('layouts.admin')

@section('title', 'Kelola Layanan Gym — Admin GymBook')
@section('page_title', 'Kelola Layanan Gym')

@section('content')
<div class="filter-bar">
    <div class="chip-group">
        <a href="{{ route('admin.services.index', array_filter(['search' => $search])) }}"
           class="chip {{ $category === '' ? 'active' : '' }}">Semua</a>
        @foreach($categories as $key => $label)
            <a href="{{ route('admin.services.index', array_filter(['category' => $key, 'search' => $search])) }}"
               class="chip {{ $category === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <form method="GET" action="{{ route('admin.services.index') }}" class="search-form" style="max-width:280px;">
            @if($category !== '')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari layanan...">
            <button type="submit" class="btn btn-dark btn-sm">Cari</button>
        </form>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">+ Tambah Layanan</a>
    </div>
</div>

<div class="card">
    @if($services->isEmpty())
        <div class="empty-state">
            <h3>Belum ada layanan gym</h3>
            <p>Mulai tambahkan kelas olahraga, personal trainer, atau fasilitas gym baru.</p>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary mt-2">+ Tambah Layanan Pertama</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Instruktur</th>
                        <th>Harga</th>
                        <th>Kuota / Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                        <tr>
                            <td>
                                <div class="cell-flex">
                                    @if($service->imageUrl())
                                        <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" class="thumb-sm">
                                    @endif
                                    <div>
                                        <div class="font-semibold">{{ $service->name }}</div>
                                        <div class="text-xs text-muted">{{ $service->reservations_count }} reservasi</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $service->category }}">{{ $service->categoryLabel() }}</span>
                            </td>
                            <td>{{ $service->instructor }}</td>
                            <td class="font-semibold">{{ $service->formattedPrice() }}</td>
                            <td>
                                <div>{{ $service->capacity }} peserta</div>
                                <div class="text-xs text-muted">{{ $service->duration_minutes }} menit</div>
                            </td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge badge-confirmed">Aktif</span>
                                @else
                                    <span class="badge badge-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; align-items:center;">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST"
                                          action="{{ route('admin.services.destroy', $service) }}"
                                          class="js-confirm-delete"
                                          data-name="{{ $service->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{ $services->links('partials.pagination') }}
@endsection
