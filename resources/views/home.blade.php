@extends('layouts.app')

@section('title', 'RasaKantor — Katering Makan Siang Kantor')

@section('hero')
<section class="hero-stage" id="heroVideoShowcase" aria-label="Etalase visual layanan katering kantor">
    <div class="container hero-split">
        <div class="hero-stage-copy">
            <div class="hero-stage-kicker">Katering Korporat Terpercaya</div>
            <h1 class="hero-stage-title">
                Makan Siang Kantor Lebih Enak, Rapi, dan Tepat Waktu.
            </h1>
            <p class="hero-stage-lead">
                Bandingkan menu dari mitra katering pilihan, atur porsi &amp; tanggal antar, dan terima invoice perusahaan dalam satu langkah.
            </p>

            <form action="{{ route('catalog') }}" method="GET" class="hero-stage-search">
                <select name="lokasi" class="form-control" aria-label="Pilih lokasi kota">
                    <option value="">Semua Kota</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
                <select name="jenis_makanan" class="form-control" aria-label="Pilih jenis makanan">
                    <option value="">Semua Jenis Menu</option>
                    @foreach($foodTypes as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-accent">Cari Katering</button>
            </form>

            <div class="hero-stage-meta">
                <span><strong>{{ $stats['merchants'] }}</strong> Mitra Katering Aktif</span>
                <span>&bull;</span>
                <span><strong>{{ $stats['menus'] }}</strong> Pilihan Menu</span>
                <span>&bull;</span>
                <span>Wilayah <strong>{{ $cities->implode(', ') }}</strong></span>
            </div>
        </div>

        <div class="hero-media-pane">
            <div class="hero-stage-slides">
                <div class="video-slide is-active"
                     data-title="Sajian Makan Siang Tim Kantor"
                     data-sub="Porsi fleksibel untuk tim harian hingga acara perusahaan, dikirim hangat sebelum jam istirahat.">
                    <img src="{{ asset('images/hero-catering.jpg') }}" alt="Sajian katering makan siang kantor">
                </div>
                <div class="video-slide"
                     data-title="Nasi Box Ayam Bakar Taliwang"
                     data-sub="Lauk Nusantara lengkap dengan kemasan rapi, higienis, dan praktis dibagikan di kantor.">
                    <img src="{{ asset('images/menu-ayam-bakar.jpg') }}" alt="Nasi Box Ayam Bakar Taliwang">
                </div>
                <div class="video-slide"
                     data-title="Executive Bento Teriyaki &amp; Rapat"
                     data-sub="Tampilan eksklusif untuk rapat direksi, tamu perusahaan, maupun makan siang divisi.">
                    <img src="{{ asset('images/menu-bento.jpg') }}" alt="Executive Bento Teriyaki">
                </div>
                <div class="video-slide"
                     data-title="Prasmanan &amp; Menu Sehat Kantor"
                     data-sub="Pilihan menu seimbang dan paket prasmanan lengkap disertai invoice resmi otomatis.">
                    <img src="{{ asset('images/menu-prasmanan.jpg') }}" alt="Prasmanan Katering Kantor">
                </div>
            </div>

            <div class="hero-media-scrim"></div>

            <div class="hero-media-footer">
                <div class="hero-media-controls-row">
                    <span class="hero-stage-caption-label">Galeri Sajian Katering</span>
                    <div class="video-controls">
                        <button type="button" class="video-play-btn" id="videoPrevBtn" aria-label="Slide sebelumnya">&lsaquo;</button>
                        <button type="button" class="video-play-btn" id="videoToggleBtn">Jeda</button>
                        <button type="button" class="video-play-btn" id="videoNextBtn" aria-label="Slide berikutnya">&rsaquo;</button>
                    </div>
                </div>
                <div class="video-caption-title" id="videoCaptionTitle">Sajian Makan Siang Tim Kantor</div>
                <div class="video-caption-sub" id="videoCaptionSub">Porsi fleksibel untuk tim harian hingga acara perusahaan, dikirim hangat sebelum jam istirahat.</div>
                <div class="video-progress-track">
                    <div class="video-progress-seg is-current"><div class="video-progress-fill"></div></div>
                    <div class="video-progress-seg"><div class="video-progress-fill"></div></div>
                    <div class="video-progress-seg"><div class="video-progress-fill"></div></div>
                    <div class="video-progress-seg"><div class="video-progress-fill"></div></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section style="padding-bottom: 36px;">
    <div class="section-header" style="margin-bottom: 16px;">
        <div>
            <h2 class="section-title">Jelajahi Menu Katering</h2>
            <p class="section-desc">Pilih kategori atau kota di bawah — daftar menu diperbarui seketika tanpa memuat ulang halaman.</p>
        </div>
        <a href="{{ route('catalog') }}" class="btn btn-outline btn-sm">Buka Pencarian Lengkap</a>
    </div>

    <div class="ajax-filter-bar" id="homeAjaxExplorer" data-endpoint="{{ route('catalog') }}">
        <div class="category-tabs" role="tablist" aria-label="Filter kategori menu">
            <button type="button" class="category-tab is-active" data-food-type="">Semua Menu</button>
            @foreach($foodTypes as $type)
                <button type="button" class="category-tab" data-food-type="{{ $type }}">{{ $type }}</button>
            @endforeach
        </div>

        <div class="ajax-city-select-wrap">
            <select id="homeAjaxCity" class="form-control" aria-label="Filter kota">
                <option value="">Semua Lokasi Kota</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}">{{ $city }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid-3" id="homeAjaxMenuGrid">
        @foreach($featuredMenus as $menu)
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
                            <button type="button"
                                    class="btn btn-outline btn-sm js-quick-view"
                                    data-url="{{ route('ajax.menus.show', $menu) }}">
                                Lihat Cepat
                            </button>
                            <a href="{{ route('merchants.show', $menu->merchant->slug) }}" class="btn btn-primary btn-sm">Pesan</a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section style="padding: 8px 0 38px;">
    <div class="workflow-strip">
        <div class="workflow-item">
            <div class="workflow-num">01 / PENCARIAN</div>
            <h3 class="workflow-title">Pilih Katering &amp; Menu</h3>
            <p class="workflow-desc">Filter katering berdasarkan lokasi kota kantor, jenis makanan, dan anggaran per porsi.</p>
        </div>
        <div class="workflow-item">
            <div class="workflow-num">02 / PENJADWALAN</div>
            <h3 class="workflow-title">Tentukan Porsi &amp; Jadwal</h3>
            <p class="workflow-desc">Masukkan jumlah porsi karyawan, tanggal pengiriman, jam pengantaran, dan catatan khusus.</p>
        </div>
        <div class="workflow-item">
            <div class="workflow-num">03 / ADMINISTRASI</div>
            <h3 class="workflow-title">Invoice Terbit Otomatis</h3>
            <p class="workflow-desc">Sistem menerbitkan invoice resmi yang langsung dapat diakses dan dicetak oleh Kantor maupun Merchant.</p>
        </div>
    </div>
</section>

<section style="padding: 6px 0 40px;">
    <div class="section-header">
        <div>
            <h2 class="section-title">Mitra Perusahaan Katering</h2>
            <p class="section-desc">Perusahaan katering berpengalaman yang melayani pemesanan harian dan acara kantor.</p>
        </div>
    </div>

    <div class="grid-3">
        @foreach($featuredMerchants as $merchant)
            <div class="card merchant-card">
                <div class="card-body" style="display:flex; flex-direction:column; height:100%;">
                    <div class="merchant-head">
                        <span class="merchant-city-label">{{ $merchant->city }}</span>
                        <span class="merchant-menu-count">{{ $merchant->menus_count }} Menu</span>
                    </div>
                    <h3 style="margin:0 0 4px; font-size:1.06rem; color:var(--denim-900);">{{ $merchant->company_name }}</h3>
                    <div style="font-size:0.82rem; font-weight:600; color:var(--text-muted); margin-bottom:8px;">
                        {{ $merchant->specialty }}
                    </div>
                    <p style="margin:0 0 16px; font-size:0.87rem; color:var(--text-muted); flex:1;">
                        {{ \Illuminate\Support\Str::limit($merchant->description, 105) }}
                    </p>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; padding-top:12px; border-top:1px solid var(--border);">
                        <span style="font-size:0.79rem; color:var(--text-muted);">Min. {{ $merchant->min_order_portions }} porsi</span>
                        <a href="{{ route('merchants.show', $merchant->slug) }}" class="btn btn-outline btn-sm">Buka Profil</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section style="padding: 6px 0 40px;">
    <div class="card">
        <div class="location-grid">
            <div>
                <div class="hero-kicker" style="margin-bottom: 6px;">Kontak &amp; Lokasi Kantor Pusat</div>
                <h2 class="section-title" style="font-size: 1.32rem; margin-bottom: 8px;">Hubungi Admin atau Kunjungi Lokasi Kami</h2>
                <p style="margin: 0 0 16px; font-size: 0.9rem; color: var(--text-muted);">
                    Untuk penawaran kontrak makan siang kantor, penyesuaian jadwal kirim, atau bantuan akun, hubungi admin kami melalui WhatsApp maupun kunjungan langsung.
                </p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <span class="contact-info-label">Admin Layanan</span>
                        <strong>{{ config('marketplace.admin_name') }}</strong>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">Nomor WhatsApp</span>
                        <strong>{{ config('marketplace.whatsapp_display') }}</strong>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">Alamat Kantor</span>
                        <strong>{{ config('marketplace.address') }}</strong>
                    </div>
                    <div class="contact-info-item">
                        <span class="contact-info-label">Jam Operasional</span>
                        <strong>{{ config('marketplace.service_hours') }}</strong>
                    </div>
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top: 16px;">
                    <a href="https://wa.me/{{ config('marketplace.whatsapp_number') }}?text={{ rawurlencode('Halo Admin ' . config('marketplace.admin_name') . ', saya ingin menanyakan kerja sama & pemesanan katering kantor di RasaKantor.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-wa">
                        Hubungi via WhatsApp
                    </a>
                    <a href="{{ config('marketplace.maps_url') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline">
                        Buka di Google Maps
                    </a>
                </div>
            </div>

            <div class="map-frame-wrap">
                <iframe
                    title="Peta Lokasi Kantor RasaKantor - Taman Pesona Taktakan Serang"
                    src="{{ config('marketplace.maps_embed_url') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

@guest
<section class="cta-band">
    <div>
        <h2>Siap Memulai Kemitraan Makan Siang Kantor?</h2>
        <p>Daftarkan perusahaan Anda untuk memesan menu harian, atau bergabung sebagai mitra katering.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('register.customer') }}" class="btn btn-accent">Daftar Sebagai Kantor</a>
        <a href="{{ route('register.merchant') }}" class="btn btn-outline" style="background:transparent; color:#fff; border-color:rgba(255,255,255,0.4);">Daftar Sebagai Katering</a>
    </div>
</section>
@endguest
@endsection
