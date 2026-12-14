@extends('layouts.app')

@section('title', 'Akses Portal — RasaKantor')

@section('content')
<div style="max-width: 480px; margin: 20px auto;">
    <div class="card">
        <div class="card-body" style="padding: 30px;">
            <div class="hero-kicker" style="margin-bottom: 6px;">Otentikasi Akun</div>
            <h1 style="margin: 0 0 6px; font-size: 1.42rem; color: var(--denim-900);">Masuk Akun RasaKantor</h1>
            <p style="margin: 0 0 22px; font-size: 0.9rem; color: var(--text-muted);">
                Masukkan email dan password akun Kantor (Customer) atau Mitra Katering (Merchant) Anda.
            </p>

            <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="nama@perusahaan.com">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>

                <div class="form-group" style="display:flex; align-items:center; justify-content:space-between;">
                    <label style="display:inline-flex; align-items:center; gap:8px; font-size:0.86rem; cursor:pointer;">
                        <input type="checkbox" name="remember" value="1"> Ingat sesi saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Masuk Sekarang</button>
            </form>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); font-size: 0.86rem; color: var(--text-muted); text-align:center;">
                Belum punya akun?
                <a href="{{ route('register.customer') }}" style="color:var(--denim-800); font-weight:700;">Daftar Kantor</a>
                &bull;
                <a href="{{ route('register.merchant') }}" style="color:var(--crimson-600); font-weight:700;">Daftar Katering</a>
            </div>
        </div>
    </div>
</div>
@endsection
