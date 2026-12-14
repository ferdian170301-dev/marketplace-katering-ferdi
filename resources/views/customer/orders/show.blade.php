@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — RasaKantor')

@section('content')
<div style="margin-bottom: 16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Riwayat Pesanan</a>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="https://wa.me/{{ config('marketplace.whatsapp_number') }}?text={{ rawurlencode('Halo Admin ' . config('marketplace.admin_name') . ', saya ingin menanyakan status pesanan ' . $order->order_code . '.') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-wa btn-sm">
            Chat WhatsApp Admin
        </a>
        @if($order->invoice)
            <a href="{{ route('invoices.show', $order->invoice->invoice_number) }}" class="btn btn-primary btn-sm">Buka &amp; Cetak Invoice</a>
        @endif
        @if($order->status === 'pending')
            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?');" style="margin:0;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger-outline btn-sm">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 26px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
            <div>
                <div style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">Kode Pesanan</div>
                <h1 style="margin:2px 0 0; font-size:1.35rem; color:var(--denim-900);">{{ $order->order_code }}</h1>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <span class="badge badge-{{ $order->status_tone }}">{{ $order->status_label }}</span>
                @if($order->invoice)
                    <span class="badge badge-{{ $order->invoice->payment_tone }}">Invoice: {{ $order->invoice->payment_label }}</span>
                @endif
            </div>
        </div>

        <div class="grid-2" style="margin-bottom: 22px;">
            <div style="padding:14px; background:var(--denim-50); border-radius:var(--radius-sm); font-size:0.9rem;">
                <div style="font-weight:700; color:var(--denim-900); margin-bottom:6px;">Mitra Katering</div>
                <div><strong>{{ $order->merchant->company_name }}</strong></div>
                <div>{{ $order->merchant->address }}</div>
                <div>Kontak: {{ $order->merchant->contact_phone }}</div>
            </div>
            <div style="padding:14px; background:var(--denim-50); border-radius:var(--radius-sm); font-size:0.9rem;">
                <div style="font-weight:700; color:var(--denim-900); margin-bottom:6px;">Informasi Pengiriman</div>
                <div><strong>Jadwal:</strong> {{ $order->delivery_date->format('d M Y') }} &bull; {{ $order->delivery_time }}</div>
                <div><strong>Alamat:</strong> {{ $order->delivery_address }}</div>
                @if($order->notes)
                    <div><strong>Catatan:</strong> {{ $order->notes }}</div>
                @endif
            </div>
        </div>

        <h2 style="margin:0 0 10px; font-size:1.05rem; color:var(--denim-900);">Rincian Menu</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah Porsi</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><strong>{{ $item->menu_name }}</strong></td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }} porsi</td>
                            <td style="text-align:right;"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>Total Keseluruhan ({{ $order->total_portions }} porsi)</strong></td>
                        <td colspan="2" style="text-align:right; font-size:1.12rem; color:var(--crimson-600);">
                            <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
