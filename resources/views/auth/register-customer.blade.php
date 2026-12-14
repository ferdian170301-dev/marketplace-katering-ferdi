@extends('layouts.app')

@section('title', 'Registrasi Kantor — RasaKantor')

@section('content')
<div style="max-width: 760px; margin: 10px auto;">
    <div class="card">
        <div class="card-body" style="padding: 30px;">
            <span class="badge badge-denim" style="margin-bottom: 10px;">Portal Kantor (Customer)</span>
            <h1 style="margin: 0 0 6px; font-size: 1.45rem; color: var(--denim-900);">Daftar Akun Perusahaan / Kantor</h1>
            <p style="margin: 0 0 22px; font-size: 0.9rem; color: var(--text-muted);">
                Mudahkan pengelolaan konsumsi makan siang karyawan dengan pencarian katering dan invoice terstruktur.
            </p>

            <form action="{{ route('register.customer.store') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="office_name">Nama Perusahaan / Kantor</label>
                        <input type="text" id="office_name" name="office_name" value="{{ old('office_name') }}" class="form-control" required placeholder="cth: PT Maju Bersama">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="pic_name">Nama PIC Pemesan</label>
                        <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name') }}" class="form-control" required placeholder="Nama HR / Admin">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Kantor</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="hr@perusahaan.co.id">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="contact_phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" class="form-control" required placeholder="0812-xxxx-xxxx">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="city">Kota Lokasi Kantor</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control" required placeholder="cth: Serang / Jakarta Selatan">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="employee_count">Estimasi Jumlah Karyawan (Opsional)</label>
                        <input type="number" id="employee_count" name="employee_count" value="{{ old('employee_count') }}" class="form-control" min="1" placeholder="cth: 50">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat Pengiriman Kantor</label>
                    <textarea id="address" name="address" rows="2" class="form-control" required placeholder="Alamat lengkap beserta gedung/lantai...">{{ old('address') }}</textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required minlength="8">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8">
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:8px;">
                    <a href="{{ route('login') }}" style="font-size:0.88rem; color:var(--denim-800); font-weight:600;">Sudah punya akun? Masuk</a>
                    <button type="submit" class="btn btn-primary">Buat Akun Kantor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
