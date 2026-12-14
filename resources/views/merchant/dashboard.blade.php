@extends('layouts.app')

@section('title', 'Dashboard Katering — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <div class="hero-kicker" style="margin-bottom:4px;">Portal Mitra Katering &bull; {{ $merchant->city }}</div>
        <h1>{{ $merchant->company_name }}</h1>
        <p>Pantau menu aktif, pesanan makan siang kantor, dan tagihan invoice dalam satu ringkasan bersih.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('merchant.menus.create') }}" class="btn btn-accent">+ Tambah Menu Baru</a>
        <a href="{{ route('merchant.profile.edit') }}" class="btn btn-outline" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.35);">Kelola Profil</a>
    </div>
</div>

<div class="grid-4" style="margin-bottom: 26px;">
    <div class="stat-card">
        <div class="stat-label">Total Menu</div>
        <div class="stat-value">{{ $stats['total_menus'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menu Aktif Tersedia</div>
        <div class="stat-value">{{ $stats['available_menus'] }}</div>
    </div>
    <div class="stat-card accent">
        <div class="stat-label">Pesanan Perlu Diproses</div>
        <div class="stat-value">{{ $stats['pending_orders'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Akumulasi Nilai Order</div>
        <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="section-header" style="margin-bottom: 14px;">
            <div>
                <h2 class="section-title" style="font-size: 1.18rem;">Pesanan Terbaru Masuk</h2>
            </div>
            <a href="{{ route('merchant.orders.index') }}" class="btn btn-outline btn-sm">Lihat Semua Order</a>
        </div>

        @if($recentOrders->isEmpty())
            <p style="margin: 10px 0; color: var(--text-muted);">Belum ada pesanan masuk dari kantor.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Kantor Pemesan</th>
                            <th>Tgl Pengiriman</th>
                            <th>Total Porsi</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_code }}</strong></td>
                                <td>
                                    <div style="font-weight:700;">{{ $order->customer->office_name }}</div>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">PIC: {{ $order->customer->pic_name }}</div>
                                </td>
                                <td>{{ $order->delivery_date->format('d M Y') }}</td>
                                <td>{{ $order->total_portions }} porsi</td>
                                <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                                <td><span class="badge badge-{{ $order->status_tone }}">{{ $order->status_label }}</span></td>
                                <td style="display:flex; gap:6px;">
                                    <a href="{{ route('merchant.orders.show', $order) }}" class="btn btn-primary btn-sm">Detail</a>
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
@endsection
