@extends('layouts.app')

@section('title', $merchant->company_name . ' — RasaKantor')

@section('content')
<div style="margin-bottom: 16px;">
    <a href="{{ route('catalog') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Katalog</a>
</div>

<div class="portal-banner">
    <div>
        <div class="hero-kicker" style="margin-bottom:4px;">
            {{ $merchant->city }} &bull; Spesialisasi: {{ $merchant->specialty }}
        </div>
        <h1>{{ $merchant->company_name }}</h1>
        <p>{{ $merchant->address }} &bull; Kontak: {{ $merchant->contact_phone }}</p>
    </div>
    <div>
        @auth
            @if(auth()->user()->isCustomer())
                <a href="{{ route('customer.orders.create', $merchant->slug) }}" class="btn btn-accent btn-lg">Buat Pesanan Kantor</a>
            @endif
        @else
            <a href="{{ route('register.customer') }}" class="btn btn-accent">Daftar Kantor untuk Memesan</a>
        @endauth
    </div>
</div>

<div class="card" style="margin-bottom: 26px;">
    <div class="card-body">
        <div class="grid-3">
            <div>
                <div style="font-size: 0.78rem; color: var(--text-muted); font-weight: 600;">Tentang Katering</div>
                <p style="margin: 4px 0 0; font-size: 0.92rem;">{{ $merchant->description ?: 'Mitra katering profesional untuk kebutuhan makan siang perusahaan.' }}</p>
            </div>
            <div>
                <div style="font-size: 0.78rem; color: var(--text-muted); font-weight: 600;">Kontak Resmi</div>
                <div style="margin-top: 4px; font-weight: 700; color: var(--denim-900);">{{ $merchant->contact_phone }}</div>
                <div style="font-size: 0.86rem; color: var(--text-muted);">{{ $merchant->contact_email }}</div>
            </div>
            <div>
                <div style="font-size: 0.78rem; color: var(--text-muted); font-weight: 600;">Ketentuan Pesanan</div>
                <div style="margin-top: 4px; font-weight: 700; color: var(--crimson-600);">Minimal {{ $merchant->min_order_portions }} porsi / order</div>
                <div style="font-size: 0.86rem; color: var(--text-muted);">Mendukung invoice resmi perusahaan</div>
            </div>
        </div>
    </div>
</div>

<div class="section-header">
    <div>
        <h2 class="section-title" style="font-size: 1.3rem;">Daftar Menu Tersedia ({{ $merchant->menus->count() }})</h2>
    </div>
</div>

@if($merchant->menus->isEmpty())
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 36px;">
            <p style="margin: 0; color: var(--text-muted);">Katering ini belum menampilkan menu aktif.</p>
        </div>
    </div>
@else
    <div class="grid-3">
        @foreach($merchant->menus as $menu)
            <article class="card menu-card">
                <div class="menu-thumb">
                    <img src="{{ $menu->photo_url }}" alt="{{ $menu->name }}">
                </div>
                <div class="menu-card-content">
                    <div class="menu-kicker">{{ $menu->food_type }}</div>
                    <h3 class="menu-title">{{ $menu->name }}</h3>
                    <p class="menu-desc">{{ $menu->description }}</p>
                    <div class="menu-meta-row">
                        <div>
                            <div class="price-tag">{{ $menu->formatted_price }}</div>
                            <div class="price-unit">Min. {{ $menu->min_portion }} porsi</div>
                        </div>
                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('customer.orders.create', ['merchant' => $merchant->slug, 'menu_id' => $menu->id]) }}" class="btn btn-primary btn-sm">Pesan Menu</a>
                            @endif
                        @else
                            <a href="{{ route('register.customer') }}" class="btn btn-outline btn-sm">Daftar untuk Pesan</a>
                        @endauth
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
