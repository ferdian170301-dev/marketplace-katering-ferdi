@extends('layouts.app')

@section('title', 'Profil Katering — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Pengelolaan Profil Perusahaan Katering</h1>
        <p>Pastikan nama usaha, alamat, kontak, dan deskripsi lengkap agar kantor mudah mempercayai layanan Anda.</p>
    </div>
    <a href="{{ route('merchants.show', $merchant->slug) }}" class="btn btn-outline" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.35);">Lihat Halaman Publik</a>
</div>

<div class="card" style="max-width: 860px; margin: 0 auto;">
    <div class="card-body" style="padding: 28px;">
        <form action="{{ route('merchant.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="company_name">Nama Perusahaan Katering</label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $merchant->company_name) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="pic_name">Nama Penanggung Jawab (PIC)</label>
                    <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', auth()->user()->name) }}" class="form-control" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="contact_phone">Nomor Kontak / WhatsApp</label>
                    <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $merchant->contact_phone) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contact_email">Email Bisnis Katering</label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $merchant->contact_email) }}" class="form-control">
                </div>
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label" for="city">Kota / Wilayah</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $merchant->city) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="specialty">Spesialisasi Makanan</label>
                    <select id="specialty" name="specialty" class="form-control" required>
                        @foreach($specialties as $type)
                            <option value="{{ $type }}" {{ old('specialty', $merchant->specialty) === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="min_order_portions">Minimal Porsi / Order</label>
                    <input type="number" id="min_order_portions" name="min_order_portions" value="{{ old('min_order_portions', $merchant->min_order_portions) }}" class="form-control" min="1" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address', $merchant->address) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi Katering</label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $merchant->description) }}</textarea>
            </div>

            <div class="form-group">
                <label style="display:inline-flex; align-items:center; gap:8px; font-weight:600; font-size:0.9rem; cursor:pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $merchant->is_active) ? 'checked' : '' }}>
                    Tampilkan perusahaan katering ini di katalog pencarian kantor
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <a href="{{ route('merchant.dashboard') }}" class="btn btn-outline">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection
