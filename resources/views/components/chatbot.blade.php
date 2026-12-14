@php
    $waNumber = config('marketplace.whatsapp_number');
    $adminName = config('marketplace.admin_name');
    $waDisplay = config('marketplace.whatsapp_display');
    $defaultWaUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode("Halo Admin {$adminName}, saya ingin bertanya mengenai layanan RasaKantor.");
@endphp

<div class="chatbot-widget no-print"
     id="chatbotWidget"
     data-wa-number="{{ $waNumber }}"
     data-admin-name="{{ $adminName }}"
     data-address="{{ config('marketplace.address') }}"
     data-maps-url="{{ config('marketplace.maps_url') }}"
     data-catalog-url="{{ route('catalog') }}">

    <div class="chatbot-panel" id="chatbotPanel" aria-hidden="true" role="dialog" aria-label="Asisten Layanan Pelanggan RasaKantor">
        <div class="chatbot-header">
            <div class="chatbot-agent">
                <div class="chatbot-avatar">{{ strtoupper(substr($adminName, 0, 1)) }}</div>
                <div>
                    <div class="chatbot-title">{{ $adminName }} &bull; Admin</div>
                    <div class="chatbot-status"><span class="chatbot-online-dot"></span> Asisten RasaKantor Aktif</div>
                </div>
            </div>
            <button type="button" class="chatbot-close" id="chatbotCloseBtn" aria-label="Tutup chat">&times;</button>
        </div>

        <div class="chatbot-messages" id="chatbotMessages">
            <div class="chat-msg chat-msg-bot">
                <div class="chat-bubble">
                    Halo! Saya asisten otomatis <strong>RasaKantor</strong> (Admin: <strong>{{ $adminName }}</strong>). Ada yang bisa saya bantu seputar pemesanan katering, minimal porsi, invoice, atau lokasi kami?
                </div>
            </div>
        </div>

        <div class="chatbot-quick-replies" id="chatbotQuickReplies">
            <button type="button" class="quick-chip" data-query="Cara pesan katering">Cara pesan katering</button>
            <button type="button" class="quick-chip" data-query="Minimal porsi dan jadwal kirim">Minimal porsi</button>
            <button type="button" class="quick-chip" data-query="Cara melihat dan cetak invoice">Cek invoice</button>
            <button type="button" class="quick-chip" data-query="Alamat lokasi dan Google Maps">Lokasi &amp; Maps</button>
        </div>

        <form class="chatbot-input-row" id="chatbotForm">
            <input type="text" id="chatbotInput" class="chatbot-input" placeholder="Ketik pertanyaan Anda..." autocomplete="off">
            <button type="submit" class="chatbot-send-btn">Kirim</button>
        </form>

        <div class="chatbot-footer-wa">
            <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener noreferrer" id="chatbotWaDirectLink" class="chatbot-wa-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2m5.81 14.08c-.24.68-1.41 1.3-1.95 1.38-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.02-1.3-4.99-4.35-5.14-4.55-.15-.2-1.23-1.63-1.23-3.11 0-1.48.77-2.21 1.05-2.51.28-.3.61-.38.81-.38.2 0 .4 0 .58.01.19.01.44-.07.69.53.26.62.87 2.14.95 2.3.08.16.13.35.03.56-.1.2-.15.33-.3.51-.15.18-.32.4-.45.54-.15.15-.31.31-.13.62.18.3.8 1.32 1.72 2.14 1.18 1.05 2.18 1.38 2.49 1.53.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.68-.15.28.1 1.76.83 2.06.98.3.15.5.23.58.35.07.12.07.7-.17 1.38Z"/>
                </svg>
                Chat WhatsApp Admin {{ $adminName }} ({{ $waDisplay }})
            </a>
        </div>
    </div>

    <button type="button" class="chatbot-trigger" id="chatbotToggleBtn" aria-expanded="false" aria-controls="chatbotPanel">
        <span class="chatbot-trigger-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
        </span>
        <span class="chatbot-trigger-text">Chat Admin</span>
    </button>
</div>
