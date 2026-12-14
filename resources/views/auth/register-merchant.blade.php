@extends('layouts.app')

@section('title', 'Registrasi Mitra Katering — RasaKantor')

@section('content')
<div style="max-width: 760px; margin: 10px auto;">
    <div class="card">
        <div class="card-body" style="padding: 30px;">
            <span class="badge badge-danger" style="margin-bottom: 10px;">Portal Katering (Merchant)</span>
            <h1 style="margin: 0 0 6px; font-size: 1.45rem; color: var(--denim-900);">Daftarkan Perusahaan Katering Anda</h1>
            <p style="margin: 0 0 22px; font-size: 0.9rem; color: var(--text-muted);">
                Kelola profil usaha, katalog menu makanan, serta terima pesanan dan invoice langsung dari perusahaan.
            </p>

            <form action="{{ route('register.merchant.store') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="company_name">Nama Perusahaan Katering</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control" required placeholder="cth: Dapur Sejahtera Katering">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="name">Nama Pemilik / PIC</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required placeholder="Nama lengkap penanggung jawab">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Login &amp; Bisnis</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="admin@kateringanda.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contact_phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" class="form-control" required placeholder="0812-xxxx-xxxx">
                    </div>
                </div>

                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label" for="city">Kota / Wilayah Layanan</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control" required placeholder="cth: Bandung / Serang">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="specialty">Spesialisasi Utama</label>
                        <select id="specialty" name="specialty" class="form-control" required>
                            @foreach(\App\Models\Menu::FOOD_TYPES as $type)
                                <option value="{{ $type }}" {{ old('specialty') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="min_order_portions">Min. Porsi / Order</label>
                        <input type="number" id="min_order_portions" name="min_order_portions" value="{{ old('min_order_portions', 10) }}" class="form-control" min="1" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat Lengkap Dapur / Katering</label>
                    <textarea id="address" name="address" rows="2" class="form-control" required placeholder="Jl. ...">{{ old('address') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi Singkat Layanan</label>
                    <textarea id="description" name="description" rows="2" class="form-control" placeholder="Ceritakan keunggulan menu, standar kebersihan, dan layanan pengiriman...">{{ old('description') }}</textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required minlength="8">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8">
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:8px;">
                    <a href="{{ route('login') }}" style="font-size:0.88rem; color:var(--denim-800); font-weight:600;">Sudah punya akun? Masuk</a>
                    <button type="submit" class="btn btn-accent">Daftarkan Katering</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
