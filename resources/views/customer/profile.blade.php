@extends('layouts.app')

@section('title', 'Profil Kantor — RasaKantor')

@section('content')
<div class="portal-banner">
    <div>
        <h1>Pengelolaan Profil Kantor</h1>
        <p>Data alamat dan PIC digunakan secara otomatis sebagai tujuan pengiriman dan informasi tagihan invoice.</p>
    </div>
</div>

<div class="card" style="max-width: 820px; margin: 0 auto;">
    <div class="card-body" style="padding: 28px;">
        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="office_name">Nama Kantor / Perusahaan</label>
                    <input type="text" id="office_name" name="office_name" value="{{ old('office_name', $customer->office_name) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="pic_name">Nama PIC Pemesan</label>
                    <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', $customer->pic_name) }}" class="form-control" required>
                </div>
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label" for="city">Kota</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $customer->city) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contact_phone">Nomor Telepon / WA</label>
                    <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $customer->contact_phone) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="employee_count">Jumlah Karyawan</label>
                    <input type="number" id="employee_count" name="employee_count" value="{{ old('employee_count', $customer->employee_count) }}" class="form-control" min="1">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Alamat Lengkap Pengiriman</label>
                <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address', $customer->address) }}</textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Profil Kantor</button>
            </div>
        </form>
    </div>
</div>
@endsection
