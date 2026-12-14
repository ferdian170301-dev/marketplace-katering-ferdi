<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RasaKantor — Marketplace Katering Makan Siang Kantor')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="utility-bar">
        <div class="container utility-inner">
            <span>Layanan Katering Korporat &bull; {{ config('marketplace.address') }}</span>
            <div class="utility-links">
                <a href="{{ config('marketplace.maps_url') }}" target="_blank" rel="noopener noreferrer" class="utility-link">Google Maps</a>
                <a href="https://wa.me/{{ config('marketplace.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="utility-link">
                    WhatsApp Admin ({{ config('marketplace.admin_name') }}): {{ config('marketplace.whatsapp_display') }}
                </a>
            </div>
        </div>
    </div>

    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
                        <path d="M7 2v20"/>
                        <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                    </svg>
                </span>
                <span>
                    RasaKantor
                    <span class="brand-subtitle">Marketplace Katering Korporat</span>
                </span>
            </a>

            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka navigasi">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            <nav class="main-nav" aria-label="Navigasi utama">
                @auth
                    @if(auth()->user()->isMerchant())
                        <a href="{{ route('merchant.dashboard') }}" class="nav-link {{ request()->routeIs('merchant.dashboard') ? 'active' : '' }}">Ringkasan</a>
                        <a href="{{ route('merchant.menus.index') }}" class="nav-link {{ request()->routeIs('merchant.menus.*') ? 'active' : '' }}">Kelola Menu</a>
                        <a href="{{ route('merchant.orders.index') }}" class="nav-link {{ request()->routeIs('merchant.orders.*') ? 'active' : '' }}">Daftar Order</a>
                        <a href="{{ route('merchant.profile.edit') }}" class="nav-link {{ request()->routeIs('merchant.profile.*') ? 'active' : '' }}">Profil Katering</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog', 'merchants.show') ? 'active' : '' }}">Cari Katering</a>
                        <a href="{{ route('customer.orders.index') }}" class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">Pesanan & Invoice</a>
                        <a href="{{ route('customer.profile.edit') }}" class="nav-link {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">Profil Kantor</a>
                    @endif
                @else
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog', 'merchants.show') ? 'active' : '' }}">Cari Katering</a>
                @endauth
            </nav>

            <div class="header-actions">
                @auth
                    <div class="user-pill">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="user-meta">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">
                                {{ auth()->user()->isMerchant() ? 'Portal Katering' : 'Portal Kantor' }}
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-danger-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('register.customer') }}" class="btn btn-primary btn-sm">Daftar Kantor</a>
                    <a href="{{ route('register.merchant') }}" class="btn btn-accent btn-sm">Mitra Katering</a>
                @endauth
            </div>
        </div>
    </header>

    @yield('hero')

    <main class="page-main">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Mohon periksa kembali isian berikut:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div style="font-size: 1.05rem; font-weight: 800; color: #fff; margin-bottom: 6px;">RasaKantor</div>
                <p style="margin: 0; color: rgba(255,255,255,0.78); max-width: 380px;">
                    Platform kemitraan katering makan siang karyawan untuk perusahaan dan mitra katering profesional.
                </p>
            </div>
            <div>
                <div style="font-weight: 700; color: #fff; margin-bottom: 6px;">Kantor Pusat &amp; Layanan</div>
                <div style="color: rgba(255,255,255,0.82); margin-bottom: 6px;">
                    {{ config('marketplace.address') }}
                </div>
                <a href="{{ config('marketplace.maps_url') }}" target="_blank" rel="noopener noreferrer" style="color: #93c5fd; font-weight: 600; text-decoration: underline;">
                    Lihat Lokasi di Google Maps &rarr;
                </a>
            </div>
            <div>
                <div style="font-weight: 700; color: #fff; margin-bottom: 6px;">Admin &amp; Bantuan Cepat</div>
                <div style="color: rgba(255,255,255,0.82); margin-bottom: 8px;">
                    Admin: <strong style="color:#fff;">{{ config('marketplace.admin_name') }}</strong><br>
                    WhatsApp: {{ config('marketplace.whatsapp_display') }}
                </div>
                <a href="https://wa.me/{{ config('marketplace.whatsapp_number') }}?text={{ rawurlencode('Halo Admin ' . config('marketplace.admin_name') . ', saya ingin berkonsultasi mengenai pemesanan katering di RasaKantor.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-wa btn-sm">
                    Chat WhatsApp Admin
                </a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>&copy; {{ date('Y') }} RasaKantor &bull; Dikelola oleh {{ config('marketplace.admin_name') }}</span>
            <span>{{ config('marketplace.service_hours') }}</span>
        </div>
    </footer>

    @include('components.quick-view-modal')
    @include('components.chatbot')

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
