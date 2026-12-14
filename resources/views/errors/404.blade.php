@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) — RasaKantor')

@section('content')
<div class="card" style="max-width: 580px; margin: 36px auto; text-align:center;">
    <div class="card-body" style="padding: 40px 28px;">
        <span class="badge badge-denim" style="margin-bottom: 12px;">Kode 404</span>
        <h1 style="margin: 0 0 10px; font-size: 1.5rem; color: var(--denim-900);">Halaman Tidak Ditemukan</h1>
        <p style="margin: 0 0 22px; color: var(--text-muted);">
            Tautan atau data yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
