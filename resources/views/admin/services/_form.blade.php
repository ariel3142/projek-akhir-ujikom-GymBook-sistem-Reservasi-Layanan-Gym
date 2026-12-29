<div class="grid-2">
    <div class="form-group">
        <label for="name" class="form-label">Nama Layanan</label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $service->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Contoh: Pilates Core Studio"
               required>
        @error('name')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="category" class="form-label">Kategori Layanan</label>
        <select id="category"
                name="category"
                class="form-control @error('category') is-invalid @enderror"
                required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $key => $label)
                <option value="{{ $key }}" {{ old('category', $service->category ?? '') === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('category')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label for="instructor" class="form-label">Nama Instruktur / Penanggung Jawab</label>
        <input type="text"
               id="instructor"
               name="instructor"
               value="{{ old('instructor', $service->instructor ?? '') }}"
               class="form-control @error('instructor') is-invalid @enderror"
               placeholder="Contoh: Coach Raka Pratama"
               required>
        @error('instructor')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="price" class="form-label">Harga per Peserta (Rp)</label>
        <input type="number"
               id="price"
               name="price"
               value="{{ old('price', $service->price ?? '') }}"
               min="0"
               step="1000"
               class="form-control @error('price') is-invalid @enderror"
               placeholder="Contoh: 100000"
               required>
        @error('price')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label for="capacity" class="form-label">Kuota Maksimal per Sesi</label>
        <input type="number"
               id="capacity"
               name="capacity"
               value="{{ old('capacity', $service->capacity ?? 10) }}"
               min="1"
               max="500"
               class="form-control @error('capacity') is-invalid @enderror"
               required>
        @error('capacity')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="duration_minutes" class="form-label">Durasi Sesi (Menit)</label>
        <input type="number"
               id="duration_minutes"
               name="duration_minutes"
               value="{{ old('duration_minutes', $service->duration_minutes ?? 60) }}"
               min="15"
               max="480"
               class="form-control @error('duration_minutes') is-invalid @enderror"
               required>
        @error('duration_minutes')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="description" class="form-label">Deskripsi Layanan</label>
    <textarea id="description"
              name="description"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Jelaskan manfaat latihan, perlengkapan yang tersedia, dan tingkat kesulitan..."
              required>{{ old('description', $service->description ?? '') }}</textarea>
    @error('description')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="image" class="form-label">Gambar Layanan <span class="text-muted">(opsional, JPG/PNG/WEBP maks. 2 MB)</span></label>
    @if(isset($service) && $service->imageUrl())
        <div class="mb-2">
            <img src="{{ $service->imageUrl() }}" alt="{{ $service->name }}" style="width:180px; height:112px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
        </div>
    @endif
    <input type="file"
           id="image"
           name="image"
           accept="image/jpeg,image/png,image/webp"
           class="form-control @error('image') is-invalid @enderror">
    @error('image')
        <span class="form-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label class="form-check">
        <input type="checkbox"
               name="is_active"
               value="1"
               {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
        <span>Tampilkan layanan ini sebagai <strong>Aktif</strong> di katalog publik</span>
    </label>
</div>
