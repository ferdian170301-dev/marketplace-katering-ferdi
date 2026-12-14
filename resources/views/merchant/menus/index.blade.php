@extends('layouts.app')

@section('title', 'Kelola Menu Katering — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Pengelolaan Menu Makanan</h1>
        <p>Tambahkan, perbarui, atau hapus paket menu katering milik {{ $merchant->company_name }}.</p>
    </div>
    <a href="{{ route('merchant.menus.create') }}" class="btn btn-accent">+ Tambah Menu</a>
</div>

@if($menus->isEmpty())
    <div class="card">
        <div class="card-body" style="text-align:center; padding:42px 20px;">
            <h2 style="margin:0 0 8px; color:var(--denim-900);">Belum Ada Menu Makanan</h2>
            <p style="margin:0 0 18px; color:var(--text-muted);">Mulai tambahkan menu makan siang beserta foto, deskripsi, dan harga agar kantor dapat memesan.</p>
            <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">Tambah Menu Pertama</a>
        </div>
    </div>
@else
    <div class="grid-3">
        @foreach($menus as $menu)
            <article class="card menu-card">
                <div class="menu-thumb">
                    <img src="{{ $menu->photo_url }}" alt="{{ $menu->name }}">
                </div>
                <div class="menu-card-content">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:6px;">
                        <span class="menu-kicker" style="margin-bottom:0;">{{ $menu->food_type }}</span>
                        <button type="button"
                                class="badge js-toggle-menu {{ $menu->is_available ? 'badge-success' : 'badge-danger' }}"
                                data-url="{{ route('merchant.menus.toggle', $menu) }}"
                                style="border:0; cursor:pointer;"
                                title="Klik untuk ubah status ketersediaan">
                            {{ $menu->is_available ? 'Tersedia' : 'Nonaktif' }}
                        </button>
                    </div>
                    <div style="font-size:0.77rem; color:var(--text-muted); margin-bottom:4px;">Min. {{ $menu->min_portion }} porsi</div>

                    <h3 class="menu-title">{{ $menu->name }}</h3>
                    <p class="menu-desc">{{ $menu->description }}</p>

                    <div class="menu-meta-row">
                        <div class="price-tag">{{ $menu->formatted_price }}</div>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('merchant.menus.edit', $menu) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form action="{{ route('merchant.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div style="margin-top: 24px;">
        {{ $menus->links() }}
    </div>
@endif
@endsection
