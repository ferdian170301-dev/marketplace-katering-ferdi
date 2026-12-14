@extends('layouts.app')

@section('title', 'Pesan Katering ' . $merchant->company_name . ' — RasaKantor')

@section('content')
<div style="margin-bottom: 16px;">
    <a href="{{ route('merchants.show', $merchant->slug) }}" class="btn btn-outline btn-sm">&larr; Kembali ke Profil {{ $merchant->company_name }}</a>
</div>

<div class="portal-banner">
    <div>
        <div class="hero-kicker" style="margin-bottom:4px;">Formulir Pemesanan Makan Siang Kantor</div>
        <h1>{{ $merchant->company_name }}</h1>
        <p>{{ $merchant->city }} &bull; Minimal total pemesanan: {{ $merchant->min_order_portions }} porsi</p>
    </div>
</div>

<form action="{{ route('customer.orders.store', $merchant->slug) }}" method="POST" id="orderCheckoutForm">
    @csrf
    <div class="checkout-grid">
        <div class="card">
            <div class="card-body">
                <h2 style="margin:0 0 6px; font-size:1.15rem; color:var(--denim-900);">1. Pilih Menu &amp; Jumlah Porsi</h2>
                <p style="margin:0 0 18px; font-size:0.88rem; color:var(--text-muted);">
                    Isi jumlah porsi pada menu yang ingin dipesan (biarkan 0 jika tidak dipesan).
                </p>

                @forelse($menus as $menu)
                    @php
                        $defaultQty = old('quantities.' . $menu->id, $preselectedMenuId === $menu->id ? $menu->min_portion : 0);
                    @endphp
                    <div class="order-menu-row">
                        <img src="{{ $menu->photo_url }}" alt="{{ $menu->name }}" class="order-menu-thumb">
                        <div class="order-menu-info">
                            <div style="font-size:0.74rem; font-weight:700; color:var(--denim-700);">{{ $menu->food_type }}</div>
                            <div style="font-weight:700; color:var(--denim-900);">{{ $menu->name }}</div>
                            <div style="font-size:0.84rem; color:var(--text-muted); margin-bottom:4px;">{{ \Illuminate\Support\Str::limit($menu->description, 80) }}</div>
                            <div style="font-weight:800; color:var(--crimson-600); font-size:0.92rem;">
                                {{ $menu->formatted_price }} <span style="font-weight:500; color:var(--text-muted); font-size:0.78rem;">(Min. {{ $menu->min_portion }} porsi)</span>
                            </div>
                        </div>
                        <div class="order-menu-qty">
                            <label class="form-label" style="font-size:0.76rem; margin-bottom:4px;" for="qty_{{ $menu->id }}">Jumlah Porsi</label>
                            <input type="number"
                                   id="qty_{{ $menu->id }}"
                                   name="quantities[{{ $menu->id }}]"
                                   value="{{ $defaultQty }}"
                                   min="0"
                                   max="10000"
                                   data-price="{{ $menu->price }}"
                                   data-name="{{ $menu->name }}"
                                   class="form-control order-qty-input">
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-muted);">Belum ada menu tersedia untuk dipesan.</p>
                @endforelse
            </div>
        </div>

        <div class="card checkout-summary-card">
            <div class="card-body">
                <h2 style="margin:0 0 14px; font-size:1.15rem; color:var(--denim-900);">2. Jadwal &amp; Pengiriman</h2>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="delivery_date">Tanggal Pengiriman</label>
                        <input type="date"
                               id="delivery_date"
                               name="delivery_date"
                               value="{{ old('delivery_date', now()->addDay()->toDateString()) }}"
                               min="{{ now()->toDateString() }}"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="delivery_time">Jam Pengiriman</label>
                        <select id="delivery_time" name="delivery_time" class="form-control" required>
                            @foreach(['10:30 WIB', '11:00 WIB', '11:30 WIB', '12:00 WIB', '12:30 WIB', '15:00 WIB'] as $time)
                                <option value="{{ $time }}" {{ old('delivery_time', '11:30 WIB') === $time ? 'selected' : '' }}>{{ $time }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="delivery_address">Alamat Pengiriman Kantor</label>
                    <textarea id="delivery_address" name="delivery_address" rows="2" class="form-control" required>{{ old('delivery_address', $customer->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="cth: Tanpa kacang, kirim ke lobby resepsionis...">{{ old('notes') }}</textarea>
                </div>

                <div style="padding:14px; background:var(--denim-50); border:1px solid var(--border); border-radius:var(--radius-sm); margin-bottom:16px;">
                    <div style="font-weight:700; font-size:0.9rem; color:var(--denim-900); margin-bottom:8px;">Ringkasan Pesanan</div>
                    <div id="summarySelectedItems" style="margin-bottom:10px;"></div>
                    <div style="border-top:1px solid var(--border); padding-top:8px; display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:4px;">
                        <span>Total Porsi</span>
                        <strong id="summaryTotalPortions">0 porsi</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:1.05rem; color:var(--denim-900);">
                        <strong>Total Tagihan</strong>
                        <strong id="summaryTotalAmount" style="color:var(--crimson-600);">Rp 0</strong>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Buat Pesanan &amp; Terbitkan Invoice</button>
            </div>
        </div>
    </div>
</form>
@endsection
