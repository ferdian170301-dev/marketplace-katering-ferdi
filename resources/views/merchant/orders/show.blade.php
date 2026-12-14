@extends('layouts.app')

@section('title', 'Detail Order ' . $order->order_code . ' — RasaKantor')

@section('content')
<div style="margin-bottom: 16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <a href="{{ route('merchant.orders.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Order</a>
    @if($order->invoice)
        <a href="{{ route('invoices.show', $order->invoice->invoice_number) }}" class="btn btn-primary btn-sm">Lihat &amp; Cetak Invoice</a>
    @endif
</div>

<div class="grid-2" style="align-items: start;">
    <div class="card">
        <div class="card-body">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <div>
                    <div style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">Kode Pesanan</div>
                    <h1 style="margin:2px 0 0; font-size:1.3rem; color:var(--denim-900);">{{ $order->order_code }}</h1>
                </div>
                <span class="badge badge-{{ $order->status_tone }}" id="merchantOrderStatusBadge">{{ $order->status_label }}</span>
            </div>

            <div style="padding:14px; background:var(--denim-50); border-radius:var(--radius-sm); margin-bottom:18px; font-size:0.9rem;">
                <div><strong>Kantor:</strong> {{ $order->customer->office_name }}</div>
                <div><strong>PIC &amp; Kontak:</strong> {{ $order->customer->pic_name }} ({{ $order->customer->contact_phone }})</div>
                <div><strong>Jadwal Pengiriman:</strong> {{ $order->delivery_date->format('d M Y') }} pukul {{ $order->delivery_time }}</div>
                <div><strong>Alamat Kirim:</strong> {{ $order->delivery_address }}</div>
                @if($order->notes)
                    <div><strong>Catatan:</strong> {{ $order->notes }}</div>
                @endif
            </div>

            <h2 style="margin:0 0 10px; font-size:1.02rem; color:var(--denim-900);">Rincian Menu Dipesan</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Porsi</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td><strong>{{ $item->menu_name }}</strong></td>
                                <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Total ({{ $order->total_portions }} porsi)</strong></td>
                            <td colspan="2" style="text-align:right; font-size:1.05rem; color:var(--denim-900);">
                                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 style="margin:0 0 6px; font-size:1.15rem; color:var(--denim-900);">Perbarui Status Order &amp; Invoice</h2>
            <p style="margin:0 0 18px; font-size:0.88rem; color:var(--text-muted);">
                Perubahan status akan langsung terlihat di portal Kantor pemesan.
            </p>

            <form action="{{ route('merchant.orders.update-status', $order) }}" method="POST" id="merchantOrderStatusForm">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label" for="status">Status Pengolahan &amp; Pengiriman</label>
                    <select id="status" name="status" class="form-control">
                        @foreach($statuses as $key => $meta)
                            <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                @if($order->invoice)
                    <div class="form-group">
                        <label class="form-label" for="payment_status">Status Pembayaran Invoice ({{ $order->invoice->invoice_number }})</label>
                        <select id="payment_status" name="payment_status" class="form-control">
                            <option value="unpaid" {{ $order->invoice->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="paid" {{ $order->invoice->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="cancelled" {{ $order->invoice->payment_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Pembaruan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
