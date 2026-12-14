@extends('layouts.app')

@section('title', 'Akses Ditolak (403) — RasaKantor')

@section('content')
<div class="card" style="max-width: 580px; margin: 36px auto; text-align:center;">
    <div class="card-body" style="padding: 40px 28px;">
        <span class="badge badge-danger" style="margin-bottom: 12px;">Kode 403</span>
        <h1 style="margin: 0 0 10px; font-size: 1.5rem; color: var(--denim-900);">Akses Portal Tidak Diizinkan</h1>
        <p style="margin: 0 0 22px; color: var(--text-muted);">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau dokumen ini.' }}
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
