# RasaKantor  Marketplace Katering Kantor (PHP Laravel)

Aplikasi web **Marketplace Katering** berbasis **PHP Laravel 11** (native MVC tanpa Filament atau *CRUD builder*) yang menghubungkan perusahaan katering (*Merchant*) dengan perusahaan/kantor (*Customer*) untuk kebutuhan makan siang karyawan.

## Fitur Utama

### 1. Halaman Publik & Fitur Interaktif (AJAX)
- **Etalase Visual 5-Detik Pertama & Galeri Slide:** Hero split-panel biru jeans solid dengan galeri hidangan dan kontrol navigasi (`‹`, `Jeda/Putar`, `›`).
- **Pencarian & Filter AJAX Real-Time:** Filter kategori jenis makanan, lokasi kota, kata kunci, dan batas harga di Beranda (`/`) maupun Katalog (`/katalog`) tanpa *reload* halaman.
- **Pratinjau Cepat (Quick-View Modal) AJAX:** Simulasi total biaya berdasarkan jumlah porsi karyawan sebelum masuk ke halaman pemesanan.
- **Chatbot Bantuan & Integrasi WhatsApp:** Asisten tanya-jawab otomatis di pojok kanan bawah yang terhubung langsung ke WhatsApp Admin (**Ferdiansyah** — `0859-7297-8367`).
- **Lokasi Kantor & Google Maps:** Informasi alamat resmi (**Taman Pesona Taktakan Blok A7 No. 10, Kecamatan Taktakan, Kota Serang, Banten**) lengkap dengan peta *embed* dan tautan Google Maps.

### 2. Portal Katering (Merchant)
- **Registrasi & Login** khusus Mitra Katering (`/daftar/katering`, `/akses-portal`).
- **Pengelolaan Profil Katering:** Nama perusahaan, kota, alamat, kontak telepon/email, spesialisasi jenis makanan, minimal porsi, dan deskripsi usaha.
- **Pengelolaan Menu (CRUD + AJAX Toggle):** Tambah, edit, dan hapus menu makanan lengkap dengan jenis makanan, deskripsi, upload foto menu, harga per porsi, serta *toggle* ketersediaan menu secara langsung.
- **Daftar Order & Invoice:** Melihat seluruh pesanan masuk, memperbarui status pesanan & pembayaran invoice secara *real-time*, serta mencetak invoice.

### 3. Portal Kantor (Customer)
- **Registrasi & Login** khusus Kantor (`/daftar/kantor`, `/akses-portal`) serta pengelolaan profil kantor.
- **Pemesanan Multi-Menu:** Pilih menu dari katering yang sama, tentukan jumlah porsi (validasi minimal porsi), tanggal pengiriman, jam pengantaran, alamat tujuan, dan catatan.
- **Invoice Otomatis:** Setelah pemesanan berhasil, sistem menerbitkan nomor invoice unik (`INV-YYYYMMDD-XXXX`) yang dapat diakses dan dicetak (`Print / Save PDF`) oleh kedua belah pihak (Merchant & Kantor).

## Persyaratan & Cara Menjalankan (XAMPP / Localhost)
- PHP >= 8.2 (Catatan: jika Apache XAMPP memakai PHP 8.0, jalankan melalui CLI dengan PHP >= 8.2 menggunakan `php artisan serve`)
- MySQL / MariaDB (XAMPP)
- Composer

### Langkah Instalasi
1. Salin `.env.example` ke `.env` dan sesuaikan konfigurasi database MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=marketplace_katering_ferdi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. Install dependensi dan buat key aplikasi:
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   ```
3. Jalankan migrasi & seeder (atau impor file SQL `database/marketplace_katering.sql` melalui phpMyAdmin):
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` di browser.

## Akun Demo Pengujian
- **http://127.0.0.1:8000/akses-portal/
- **Portal Kantor (Customer):** `kantor@rasakantor.test` / `password123`
- **Portal Katering (Merchant):** `merchant@rasakantor.test` / `password123`
