@extends('layouts.app')

@section('title', 'Dashboard Kantor — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <div class="hero-kicker" style="margin-bottom:4px;">Portal Kantor &bull; {{ $customer->city }}</div>
        <h1>{{ $customer->office_name }}</h1>
        <p>PIC: {{ $customer->pic_name }} &bull; Cari katering, jadwalkan pengantaran makan siang, dan akses invoice resmi.</p>
    </div>
    <a href="{{ route('catalog') }}" class="btn btn-accent">Cari &amp; Pesan Katering</a>
</div>

<div class="grid-3" style="margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-label">Pesanan Berjalan</div>
        <div class="stat-value">{{ $stats['active_orders'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pesanan Selesai</div>
        <div class="stat-value">{{ $stats['completed_orders'] }}</div>
    </div>
    <div class="stat-card accent">
        <div class="stat-label">Total Pengeluaran Konsumsi</div>
        <div class="stat-value">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="card" style="margin-bottom: 24px;">
    <div class="card-body">
        <h2 style="margin:0 0 12px; font-size:1.12rem; color:var(--denim-900);">Pencarian Cepat Katering</h2>
        <form action="{{ route('catalog') }}" method="GET" class="grid-4" style="align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="q_dash">Kata Kunci</label>
                <input type="text" id="q_dash" name="q" class="form-control" placeholder="Ayam bakar, bento...">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="lokasi_dash">Lokasi</label>
                <select id="lokasi_dash" name="lokasi" class="form-control">
                    <option value="">Semua Lokasi</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" {{ $customer->city === $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="jenis_dash">Jenis Makanan</label>
                <select id="jenis_dash" name="jenis_makanan" class="form-control">
                    <option value="">Semua Jenis</option>
                    @foreach($foodTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cari Katering</button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom: 26px;">
    <div class="card-body">
        <div class="section-header" style="margin-bottom: 14px;">
            <div>
                <h2 class="section-title" style="font-size: 1.18rem;">Pesanan &amp; Invoice Terbaru</h2>
            </div>
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline btn-sm">Semua Pesanan</a>
        </div>

        @if($recentOrders->isEmpty())
            <p style="margin:10px 0; color:var(--text-muted);">Belum ada pesanan makan siang. Mulai pilih katering di katalog.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Perusahaan Katering</th>
                            <th>Tgl Kirim</th>
                            <th>Porsi</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_code }}</strong></td>
                                <td>{{ $order->merchant->company_name }}</td>
                                <td>{{ $order->delivery_date->format('d M Y') }}</td>
                                <td>{{ $order->total_portions }} porsi</td>
                                <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                                <td><span class="badge badge-{{ $order->status_tone }}">{{ $order->status_label }}</span></td>
                                <td style="display:flex; gap:6px;">
                                    <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-primary btn-sm">Detail</a>
                                    @if($order->invoice)
                                        <a href="{{ route('invoices.show', $order->invoice->invoice_number) }}" class="btn btn-outline btn-sm">Invoice</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="section-header">
    <div>
        <h2 class="section-title" style="font-size:1.2rem;">Rekomendasi Menu Kantor</h2>
    </div>
    <a href="{{ route('catalog') }}" class="btn btn-outline btn-sm">Jelajahi Semua</a>
</div>

<div class="grid-3">
    @foreach($recommendedMenus as $menu)
        <article class="card menu-card">
            <div class="menu-thumb">
                <img src="{{ $menu->photo_url }}" alt="{{ $menu->name }}">
            </div>
            <div class="menu-card-content">
                <div class="menu-kicker">{{ $menu->food_type }} &bull; {{ $menu->merchant->city }}</div>
                <h3 class="menu-title">{{ $menu->name }}</h3>
                <div class="menu-merchant-line">{{ $menu->merchant->company_name }}</div>
                <p class="menu-desc">{{ $menu->description }}</p>
                <div class="menu-meta-row">
                    <div class="price-tag">{{ $menu->formatted_price }}</div>
                    <a href="{{ route('customer.orders.create', ['merchant' => $menu->merchant->slug, 'menu_id' => $menu->id]) }}" class="btn btn-accent btn-sm">Pesan</a>
                </div>
            </div>
        </article>
    @endforeach
</div>
@endsection
