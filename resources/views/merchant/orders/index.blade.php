@extends('layouts.app')

@section('title', 'Daftar Order Masuk — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Daftar Order &amp; Invoice Masuk</h1>
        <p>Pantau seluruh pesanan dari perusahaan mitra dan kelola status proses maupun pembayarannya.</p>
    </div>
    <form action="{{ route('merchant.orders.index') }}" method="GET" style="display:flex; gap:8px;">
        <select name="status" class="form-control" style="min-width:190px;">
            <option value="">Semua Status</option>
            @foreach($statuses as $key => $meta)
                <option value="{{ $key }}" {{ $selectedStatus === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-accent">Filter</button>
    </form>
</div>

<div class="card">
    <div class="card-body">
        @if($orders->isEmpty())
            <p style="margin: 14px 0; text-align:center; color:var(--text-muted);">Belum ada pesanan untuk filter ini.</p>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Invoice</th>
                            <th>Kantor Pemesan</th>
                            <th>Jadwal Kirim</th>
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
                                    <div style="font-weight:700;">{{ $order->customer->office_name }}</div>
                                    <div style="font-size:0.78rem; color:var(--text-muted);">{{ $order->customer->city }} &bull; {{ $order->customer->contact_phone }}</div>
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
                                <td>
                                    <a href="{{ route('merchant.orders.show', $order) }}" class="btn btn-primary btn-sm">Kelola</a>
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
