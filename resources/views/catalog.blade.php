@extends('layouts.app')

@section('title', 'Cari Katering & Menu — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Cari Katering &amp; Menu Makan Siang</h1>
        <p>Temukan perusahaan katering sesuai lokasi kantor, jenis hidangan, dan batas harga per porsi.</p>
    </div>
    @auth
        @if(auth()->user()->isCustomer())
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline" style="background:rgba(255,255,255,0.14); color:#fff; border-color:rgba(255,255,255,0.35);">Riwayat Pesanan Saya</a>
        @endif
    @endauth
</div>

<div class="card" style="margin-bottom: 26px;">
    <div class="card-body">
        <form action="{{ route('catalog') }}" method="GET" id="catalogAjaxForm" data-endpoint="{{ route('catalog') }}" class="grid-4" style="align-items: end;">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="q">Kata Kunci</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Nama menu atau katering...">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="lokasi">Lokasi Kota</label>
                <select id="lokasi" name="lokasi" class="form-control">
                    <option value="">Semua Kota</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" {{ $filters['lokasi'] === $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="jenis_makanan">Jenis Makanan</label>
                <select id="jenis_makanan" name="jenis_makanan" class="form-control">
                    <option value="">Semua Jenis</option>
                    @foreach($foodTypes as $type)
                        <option value="{{ $type }}" {{ $filters['jenis_makanan'] === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="catalog-filter-actions">
                <div class="form-group" style="margin-bottom:0; flex:1; min-width:120px;">
                    <label class="form-label" for="max_harga">Maks. Harga</label>
                    <input type="number" id="max_harga" name="max_harga" value="{{ $filters['max_harga'] }}" class="form-control" placeholder="cth: 45000" min="1000" step="1000">
                </div>
                <div style="display:flex; align-items:flex-end; gap:6px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('catalog') }}" class="btn btn-outline">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="section-header" style="margin-bottom: 16px;">
    <div>
        <h2 class="section-title" style="font-size: 1.25rem;">Hasil Menu Tersedia (<span id="catalogMenuCount">{{ $menus->total() }}</span>)</h2>
    </div>
</div>

<div id="catalogAjaxResults">
@if($menus->isEmpty())
    <div class="card" style="margin-bottom: 32px;">
        <div class="card-body" style="text-align: center; padding: 36px 20px;">
            <h3 style="margin: 0 0 8px; color: var(--denim-900);">Menu tidak ditemukan</h3>
            <p style="margin: 0 0 16px; color: var(--text-muted);">Coba ubah kata kunci pencarian atau pilih lokasi dan jenis makanan lainnya.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary btn-sm">Tampilkan Semua Menu</a>
        </div>
    </div>
@else
    <div class="grid-3" style="margin-bottom: 24px;" id="catalogMenuGrid">
        @foreach($menus as $menu)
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
                        <div>
                            <div class="price-tag">{{ $menu->formatted_price }}</div>
                            <div class="price-unit">Min. {{ $menu->min_portion }} porsi</div>
                        </div>
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            <button type="button" class="btn btn-outline btn-sm js-quick-view" data-url="{{ route('ajax.menus.show', $menu) }}">Lihat Cepat</button>
                            @auth
                                @if(auth()->user()->isCustomer())
                                    <a href="{{ route('customer.orders.create', ['merchant' => $menu->merchant->slug, 'menu_id' => $menu->id]) }}" class="btn btn-accent btn-sm">Pesan Menu</a>
                                @else
                                    <a href="{{ route('merchants.show', $menu->merchant->slug) }}" class="btn btn-outline btn-sm">Lihat Katering</a>
                                @endif
                            @else
                                <a href="{{ route('merchants.show', $menu->merchant->slug) }}" class="btn btn-primary btn-sm">Pesan</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div style="margin-bottom: 36px;" id="catalogPaginationWrap">
        {{ $menus->links() }}
    </div>
@endif
</div>

<div class="section-header" style="margin-bottom: 16px;">
    <div>
        <h2 class="section-title" style="font-size: 1.25rem;">Daftar Perusahaan Katering ({{ $merchants->count() }})</h2>
    </div>
</div>

<div class="grid-3">
    @foreach($merchants as $merchant)
        <div class="card">
            <div class="card-body">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <span class="badge badge-denim">{{ $merchant->city }}</span>
                    <span style="font-size:0.78rem; font-weight:700; color:var(--crimson-600);">{{ $merchant->menus_count }} Menu Aktif</span>
                </div>
                <h3 style="margin:0 0 6px; font-size:1.05rem; color:var(--denim-900);">{{ $merchant->company_name }}</h3>
                <div style="font-size:0.82rem; color:var(--denim-700); font-weight:600; margin-bottom:6px;">{{ $merchant->specialty }}</div>
                <p style="margin:0 0 14px; font-size:0.86rem; color:var(--text-muted);">{{ \Illuminate\Support\Str::limit($merchant->address, 75) }}</p>
                <a href="{{ route('merchants.show', $merchant->slug) }}" class="btn btn-outline btn-sm" style="width:100%;">Buka Profil Katering</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
