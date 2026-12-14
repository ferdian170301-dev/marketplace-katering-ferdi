@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number . ' — RasaKantor')

@section('content')
<div class="no-print" style="max-width: 860px; margin: 0 auto 16px; display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
    @if($isMerchant)
        <a href="{{ route('merchant.orders.show', $order) }}" class="btn btn-outline btn-sm">&larr; Kembali ke Detail Order</a>
    @else
        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-outline btn-sm">&larr; Kembali ke Detail Pesanan</a>
    @endif

    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="https://wa.me/{{ config('marketplace.whatsapp_number') }}?text={{ rawurlencode('Halo Admin ' . config('marketplace.admin_name') . ', saya ingin konfirmasi mengenai Invoice ' . $invoice->invoice_number . ' (' . $order->order_code . ').') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-wa btn-sm">
            Konfirmasi via WhatsApp
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF Invoice</button>
    </div>
</div>

<div class="card invoice-sheet" style="max-width: 860px; margin: 0 auto;">
    <div style="height: 6px; background: linear-gradient(90deg, var(--denim-800) 72%, var(--crimson-600) 72%);"></div>
    <div class="card-body invoice-body">
        <div class="invoice-header-row">
            <div>
                <div style="font-size:1.35rem; font-weight:800; color:var(--denim-900); letter-spacing:-0.02em;">INVOICE RESMI</div>
                <div style="font-size:0.95rem; font-weight:700; color:var(--denim-700); margin-top:2px;">{{ $invoice->invoice_number }}</div>
                <div style="font-size:0.84rem; color:var(--text-muted); margin-top:4px;">
                    Kode Order: <strong>{{ $order->order_code }}</strong>
                </div>
            </div>

            <div class="invoice-meta-col">
                <span class="badge badge-{{ $invoice->payment_tone }}" style="font-size:0.85rem; padding:6px 14px;">
                    Status Pembayaran: {{ $invoice->payment_label }}
                </span>
                <div style="font-size:0.84rem; color:var(--text-muted); margin-top:8px;">
                    Tanggal Terbit: <strong>{{ $invoice->issued_at->format('d M Y, H:i') }} WIB</strong><br>
                    Jatuh Tempo: <strong>{{ $invoice->due_date->format('d M Y') }}</strong>
                    @if($invoice->paid_at)
                        <br>Dibayar pada: <strong>{{ $invoice->paid_at->format('d M Y, H:i') }} WIB</strong>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid-2" style="margin-bottom: 26px;">
            <div style="padding:16px; background:var(--denim-50); border-radius:var(--radius-sm);">
                <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.04em; color:var(--denim-700); margin-bottom:6px;">
                    Diterbitkan Oleh (Katering)
                </div>
                <div style="font-size:1.02rem; font-weight:800; color:var(--denim-900);">{{ $order->merchant->company_name }}</div>
                <div style="font-size:0.88rem; color:var(--text-muted); margin-top:4px;">
                    {{ $order->merchant->address }}<br>
                    {{ $order->merchant->city }}<br>
                    Telp: {{ $order->merchant->contact_phone }}<br>
                    Email: {{ $order->merchant->contact_email }}
                </div>
            </div>

            <div style="padding:16px; background:var(--denim-50); border-radius:var(--radius-sm);">
                <div style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.04em; color:var(--crimson-600); margin-bottom:6px;">
                    Tagihan Kepada (Kantor)
                </div>
                <div style="font-size:1.02rem; font-weight:800; color:var(--denim-900);">{{ $order->customer->office_name }}</div>
                <div style="font-size:0.88rem; color:var(--text-muted); margin-top:4px;">
                    PIC: {{ $order->customer->pic_name }}<br>
                    {{ $order->delivery_address }}<br>
                    Telp: {{ $order->customer->contact_phone }}<br>
                    Jadwal Kirim: <strong>{{ $order->delivery_date->format('d M Y') }} ({{ $order->delivery_time }})</strong>
                </div>
            </div>
        </div>

        <div class="table-wrap" style="margin-bottom: 22px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Deskripsi Menu Makanan</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah Porsi</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><strong>{{ $item->menu_name }}</strong></td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }} porsi</td>
                            <td style="text-align:right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:20px; padding-top:16px; border-top:1px solid var(--border);">
            <div style="max-width:420px; font-size:0.84rem; color:var(--text-muted);">
                @if($order->notes)
                    <div style="margin-bottom:8px;">
                        <strong style="color:var(--denim-900);">Catatan Pesanan:</strong> {{ $order->notes }}
                    </div>
                @endif
                <div>Invoice ini dihasilkan secara otomatis oleh platform <strong>RasaKantor</strong> dan sah digunakan sebagai bukti transaksi oleh pihak Katering maupun Kantor.</div>
            </div>

            <div style="min-width:260px;">
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:6px;">
                    <span style="color:var(--text-muted);">Subtotal ({{ $order->total_portions }} porsi)</span>
                    <strong>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:10px;">
                    <span style="color:var(--text-muted);">Biaya Layanan Platform</span>
                    <strong>Rp {{ number_format($invoice->service_fee, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; padding-top:10px; border-top:2px solid var(--denim-800); font-size:1.15rem;">
                    <strong style="color:var(--denim-900);">Total Tagihan</strong>
                    <strong style="color:var(--crimson-600);">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
