@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Menu' : 'Tambah Menu') . ' — RasaKantor')

@section('content')
<div style="margin-bottom: 16px;">
    <a href="{{ route('merchant.menus.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Menu</a>
</div>

<div class="card" style="max-width: 780px; margin: 0 auto;">
    <div class="card-body" style="padding: 28px;">
        <h1 style="margin: 0 0 6px; font-size: 1.4rem; color: var(--denim-900);">
            {{ $isEdit ? 'Edit Menu Makanan' : 'Tambah Menu Makanan Baru' }}
        </h1>
        <p style="margin: 0 0 22px; font-size: 0.9rem; color: var(--text-muted);">
            Lengkapi detail nama hidangan, jenis makanan, deskripsi, foto berkualitas baik, dan harga per porsi.
        </p>

        <form action="{{ $isEdit ? route('merchant.menus.update', $menu) : route('merchant.menus.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Nama Menu</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" class="form-control" required placeholder="cth: Nasi Box Ayam Bakar Madu">
                </div>

                <div class="form-group">
                    <label class="form-label" for="food_type">Jenis Makanan</label>
                    <select id="food_type" name="food_type" class="form-control" required>
                        @foreach($foodTypes as $type)
                            <option value="{{ $type }}" {{ old('food_type', $menu->food_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="price">Harga per Porsi (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}" class="form-control" min="1000" step="500" required placeholder="35000">
                </div>

                <div class="form-group">
                    <label class="form-label" for="min_portion">Minimal Pemesanan (Porsi)</label>
                    <input type="number" id="min_portion" name="min_portion" value="{{ old('min_portion', $menu->min_portion ?? 10) }}" class="form-control" min="1" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi Menu</label>
                <textarea id="description" name="description" rows="4" class="form-control" required placeholder="Jelaskan isi lauk, sayuran, sambal, dan kemasan...">{{ old('description', $menu->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="menuPhotoInput">
                    Foto Menu {{ $isEdit ? '(Opsional jika tidak diganti)' : '(Wajib)' }}
                </label>
                <input type="file" id="menuPhotoInput" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control" {{ $isEdit ? '' : 'required' }}>
                <div class="form-hint">Format JPG, PNG, atau WEBP maksimal 2 MB.</div>

                <div style="margin-top: 12px;">
                    <img id="menuPhotoPreview"
                         src="{{ $isEdit ? $menu->photo_url : '' }}"
                         alt="Preview foto menu"
                         style="{{ $isEdit ? 'display:block;' : 'display:none;' }} width: 240px; height: 150px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border);">
                </div>
            </div>

            <div class="form-group">
                <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; font-size:0.9rem; cursor:pointer;">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $isEdit ? $menu->is_available : true) ? 'checked' : '' }}>
                    Menu aktif dan siap dipesan oleh kantor
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top: 10px;">
                <a href="{{ route('merchant.menus.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Menu' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
