@extends('layouts.app')

@section('title', 'Daftar Layanan Gym — GymBook')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>Daftar Layanan Gym</h1>
        <p>Temukan kelas olahraga, sesi personal trainer, dan fasilitas pemulihan yang sesuai dengan target kebugaran Anda.</p>
    </div>
</div>

<section class="section" style="padding-top:32px;">
    <div class="container">
        <div class="filter-bar">
            <div class="chip-group">
                <a href="{{ route('services.index', array_filter(['search' => $search])) }}"
                   class="chip {{ $category === '' ? 'active' : '' }}">Semua</a>
                @foreach($categories as $key => $label)
                    <a href="{{ route('services.index', array_filter(['category' => $key, 'search' => $search])) }}"
                       class="chip {{ $category === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('services.index') }}" class="search-form">
                @if($category !== '')
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari layanan atau instruktur...">
                <button type="submit" class="btn btn-dark">Cari</button>
            </form>
        </div>

        @if($services->isEmpty())
            <div class="card empty-state">
                <div class="empty-state-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h3>Layanan tidak ditemukan</h3>
                <p>Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('services.index') }}" class="btn btn-outline mt-2">Reset Filter</a>
            </div>
        @else
            <div class="grid-3">
                @foreach($services as $service)
                    <article class="service-card">
                        <div class="service-media">
                            @if($service->imageUrl())
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}">
                            @endif
                            <span class="badge badge-{{ $service->category }} media-badge">{{ $service->categoryLabel() }}</span>
                        </div>
                        <div class="service-content">
                            <h2 class="service-title">{{ $service->name }}</h2>
                            <div class="service-meta">
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                    {{ $service->instructor }}
                                </span>
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                    {{ $service->duration_minutes }} mnt
                                </span>
                                <span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Maks {{ $service->capacity }} org
                                </span>
                            </div>
                            <p class="service-desc">{{ $service->description }}</p>
                            <div class="service-footer">
                                <div class="price-tag">
                                    {{ $service->formattedPrice() }}
                                    <small>per peserta / sesi</small>
                                </div>
                                <a href="{{ route('services.show', $service) }}" class="btn btn-primary btn-sm">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $services->links('partials.pagination') }}
        @endif
    </div>
</section>
@endsection
