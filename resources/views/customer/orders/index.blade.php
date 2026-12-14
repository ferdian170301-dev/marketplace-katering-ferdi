@extends('layouts.app')

@section('title', 'Pesanan & Invoice Kantor — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Riwayat Pesanan &amp; Invoice</h1>
        <p>Daftar seluruh pemesanan katering milik {{ $customer->office_name }} beserta akses langsung ke invoice resmi.</p>
    </div>
    <a href="{{ route('catalog') }}" class="btn btn-accent">+ Pesan Katering Baru</a>
</div>

<div class="card">
    <div class="card-body">
        @if($orders->isEmpty())
            <div style="text-align:center; padding:34px 20px;">
                <p style="margin:0 0 14px; color:var(--text-muted);">Belum ada transaksi pemesanan katering.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-sm">Cari Katering Sekarang</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Nomor Invoice</th>
                            <th>Katering</th>
                            <th>Pengiriman</th>
                            <th>Total</th>
                            <th>Status Order</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_code }}</strong></td>
                                <td>
                                    @if($order->invoice)
                                        <a href="{{ route('invoices.show', $order->invoice->invoice_number) }}" style="color:var(--denim-700); font-weight:700;">
                                            {{ $order->invoice->invoice_number }}
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight:700;">{{ $order->merchant->company_name }}</div>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">{{ $order->merchant->city }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->delivery_date->format('d M Y') }}</div>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">{{ $order->delivery_time }}</div>
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">{{ $order->total_portions }} porsi</div>
                                </td>
                                <td><span class="badge badge-{{ $order->status_tone }}">{{ $order->status_label }}</span></td>
                                <td>
                                    @if($order->invoice)
                                        <span class="badge badge-{{ $order->invoice->payment_tone }}">{{ $order->invoice->payment_label }}</span>
                                    @endif
                                </td>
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

            <div style="margin-top: 18px;">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
