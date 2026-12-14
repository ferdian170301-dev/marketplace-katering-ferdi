document.addEventListener('DOMContentLoaded', () => {
    // Mobile top-navbar toggle
    const header = document.getElementById('siteHeader');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    if (header && mobileBtn) {
        mobileBtn.addEventListener('click', () => {
            header.classList.toggle('is-open');
        });
    }

    // Hero Animated Video-Style Showcase
    const showcase = document.getElementById('heroVideoShowcase');
    if (showcase) {
        const slides = Array.from(showcase.querySelectorAll('.video-slide'));
        const segments = Array.from(showcase.querySelectorAll('.video-progress-seg'));
        const playBtn = document.getElementById('videoToggleBtn');
        const prevBtn = document.getElementById('videoPrevBtn');
        const nextBtn = document.getElementById('videoNextBtn');
        const captionTitle = document.getElementById('videoCaptionTitle');
        const captionSub = document.getElementById('videoCaptionSub');

        let activeIndex = 0;
        let isPaused = false;
        let timer = null;

        const renderSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                slide.classList.toggle('is-active', i === activeIndex);
            });

            segments.forEach((seg, i) => {
                seg.classList.remove('is-done', 'is-current');
                if (i < activeIndex) {
                    seg.classList.add('is-done');
                } else if (i === activeIndex) {
                    // Force animation restart cleanly
                    void seg.offsetWidth;
                    seg.classList.add('is-current');
                }
            });

            const currentSlide = slides[activeIndex];
            if (captionTitle && captionSub && currentSlide) {
                captionTitle.textContent = currentSlide.dataset.title || '';
                captionSub.textContent = currentSlide.dataset.sub || '';
            }
        };

        const scheduleNext = () => {
            clearInterval(timer);
            timer = setInterval(() => {
                if (!isPaused) {
                    renderSlide(activeIndex + 1);
                }
            }, 5000);
        };

        if (playBtn) {
            playBtn.addEventListener('click', () => {
                isPaused = !isPaused;
                showcase.classList.toggle('is-paused', isPaused);
                playBtn.textContent = isPaused ? 'Putar' : 'Jeda';
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                renderSlide(activeIndex - 1);
                scheduleNext();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                renderSlide(activeIndex + 1);
                scheduleNext();
            });
        }

        segments.forEach((seg, idx) => {
            seg.addEventListener('click', () => {
                renderSlide(idx);
                scheduleNext();
            });
        });

        renderSlide(0);
        scheduleNext();
    }

    // Live Image Preview on Menu Form
    const photoInput = document.getElementById('menuPhotoInput');
    const photoPreview = document.getElementById('menuPhotoPreview');
    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                photoPreview.src = ev.target.result;
                photoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    // Real-time Order Summary Calculator
    const orderForm = document.getElementById('orderCheckoutForm');
    if (orderForm) {
        const qtyInputs = Array.from(orderForm.querySelectorAll('.order-qty-input'));
        const totalPortionsEl = document.getElementById('summaryTotalPortions');
        const totalAmountEl = document.getElementById('summaryTotalAmount');
        const itemsListEl = document.getElementById('summarySelectedItems');

        const formatRupiah = (num) => 'Rp ' + num.toLocaleString('id-ID');

        const recalc = () => {
            let portions = 0;
            let amount = 0;
            const chosen = [];

            qtyInputs.forEach((input) => {
                const qty = Math.max(0, parseInt(input.value || '0', 10));
                const price = parseInt(input.dataset.price || '0', 10);
                const name = input.dataset.name || 'Menu';
                if (qty > 0) {
                    portions += qty;
                    const sub = qty * price;
                    amount += sub;
                    chosen.push({ name, qty, sub });
                }
            });

            if (totalPortionsEl) totalPortionsEl.textContent = portions + ' porsi';
            if (totalAmountEl) totalAmountEl.textContent = formatRupiah(amount);

            if (itemsListEl) {
                if (chosen.length === 0) {
                    itemsListEl.innerHTML = '<div style="color: var(--text-muted); font-size: 0.86rem;">Belum ada menu dipilih.</div>';
                } else {
                    itemsListEl.innerHTML = chosen.map((item) =>
                        `<div style="display:flex;justify-content:space-between;gap:8px;font-size:0.86rem;margin-bottom:6px;">
                            <span>${item.name} <strong>&times; ${item.qty}</strong></span>
                            <strong>${formatRupiah(item.sub)}</strong>
                        </div>`
                    ).join('');
                }
            }
        };

        qtyInputs.forEach((input) => input.addEventListener('input', recalc));
        recalc();
    }

    // Customer Support Chatbot + WhatsApp Direct Integration
    const chatbotWidget = document.getElementById('chatbotWidget');
    if (chatbotWidget) {
        const panel = document.getElementById('chatbotPanel');
        const toggleBtn = document.getElementById('chatbotToggleBtn');
        const closeBtn = document.getElementById('chatbotCloseBtn');
        const messagesEl = document.getElementById('chatbotMessages');
        const formEl = document.getElementById('chatbotForm');
        const inputEl = document.getElementById('chatbotInput');
        const waDirectLink = document.getElementById('chatbotWaDirectLink');
        const quickChips = Array.from(chatbotWidget.querySelectorAll('.quick-chip'));

        const waNumber = chatbotWidget.dataset.waNumber || '6285972978367';
        const adminName = chatbotWidget.dataset.adminName || 'Ferdiansyah';
        const officeAddress = chatbotWidget.dataset.address || 'Taman Pesona Taktakan Blok A7 No. 10, Kecamatan Taktakan, Kota Serang, Banten';
        const mapsUrl = chatbotWidget.dataset.mapsUrl || 'https://maps.app.goo.gl/owrDrHLNRewQcNx3A';
        const catalogUrl = chatbotWidget.dataset.catalogUrl || '/katalog';

        const buildWaHref = (questionText) => {
            const msg = questionText
                ? `Halo Admin ${adminName}, saya ingin bertanya: ${questionText}`
                : `Halo Admin ${adminName}, saya ingin bertanya mengenai layanan RasaKantor.`;
            return `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
        };

        const setOpen = (open) => {
            panel.classList.toggle('is-open', open);
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && inputEl) {
                setTimeout(() => inputEl.focus(), 60);
            }
        };

        toggleBtn.addEventListener('click', () => {
            setOpen(!panel.classList.contains('is-open'));
        });

        closeBtn.addEventListener('click', () => setOpen(false));

        const appendMessage = (sender, text, extraLink) => {
            const wrapper = document.createElement('div');
            wrapper.className = `chat-msg ${sender === 'user' ? 'chat-msg-user' : 'chat-msg-bot'}`;

            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble';
            bubble.textContent = text;

            if (extraLink && extraLink.url && extraLink.label) {
                const br = document.createElement('br');
                const anchor = document.createElement('a');
                anchor.href = extraLink.url;
                anchor.textContent = extraLink.label;
                anchor.className = 'chat-inline-link';
                if (extraLink.external) {
                    anchor.target = '_blank';
                    anchor.rel = 'noopener noreferrer';
                }
                bubble.appendChild(br);
                bubble.appendChild(anchor);
            }

            wrapper.appendChild(bubble);
            messagesEl.appendChild(wrapper);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        };

        const resolveBotReply = (query) => {
            const q = query.toLowerCase();

            if (q.includes('invoice') || q.includes('tagihan') || q.includes('cetak') || q.includes('bayar') || q.includes('lunas')) {
                return {
                    text: 'Setelah kantor menyelesaikan pemesanan, sistem otomatis menerbitkan nomor Invoice (INV-...). Anda dapat membukanya di menu "Pesanan & Invoice" lalu klik "Cetak / Simpan PDF Invoice". Invoice juga tampil di portal Mitra Katering.',
                    link: { label: 'Lanjut konfirmasi ke WhatsApp Admin', url: buildWaHref(query), external: true }
                };
            }

            if (q.includes('porsi') || q.includes('minimal') || q.includes('jadwal') || q.includes('kirim') || q.includes('antar')) {
                return {
                    text: 'Minimal pemesanan menyesuaikan ketentuan masing-masing katering (umumnya mulai 10 porsi per pesanan). Kantor bisa memilih tanggal pengantaran, jam kirim (10.30 - 15.00 WIB), serta catatan khusus menu.',
                    link: { label: 'Lihat Katalog Katering', url: catalogUrl, external: false }
                };
            }

            if (q.includes('lokasi') || q.includes('alamat') || q.includes('maps') || q.includes('peta') || q.includes('taktakan') || q.includes('serang')) {
                return {
                    text: `Kantor pusat RasaKantor beralamat di ${officeAddress}. Kami juga melayani mitra katering di Serang, Bandung, dan Jakarta Selatan.`,
                    link: { label: 'Buka Lokasi di Google Maps', url: mapsUrl, external: true }
                };
            }

            if (q.includes('pesan') || q.includes('order') || q.includes('menu') || q.includes('harga') || q.includes('cari')) {
                return {
                    text: 'Untuk memesan: (1) Daftar/Login sebagai Kantor, (2) Cari katering di Katalog berdasarkan lokasi & jenis makanan, (3) Pilih menu, jumlah porsi, dan tanggal kirim. Total tagihan dihitung otomatis.',
                    link: { label: 'Buka Halaman Cari Katering', url: catalogUrl, external: false }
                };
            }

            if (q.includes('wa') || q.includes('whatsapp') || q.includes('admin') || q.includes('ferdi') || q.includes('kontak') || q.includes('hubungi')) {
                return {
                    text: `Anda bisa terhubung langsung dengan Admin ${adminName} melalui WhatsApp di 0859-7297-8367 (Senin - Sabtu, 08.00 - 17.00 WIB).`,
                    link: { label: `Chat WhatsApp Admin ${adminName}`, url: buildWaHref(query), external: true }
                };
            }

            return {
                text: `Terima kasih atas pertanyaannya! Agar dibantu lebih detail untuk kebutuhan makan siang kantor Anda, silakan lanjutkan obrolan langsung dengan Admin ${adminName} di WhatsApp.`,
                link: { label: `Tanya Langsung via WhatsApp (${adminName})`, url: buildWaHref(query), external: true }
            };
        };

        const handleUserQuery = (rawText) => {
            const text = rawText.trim();
            if (!text) return;

            appendMessage('user', text);
            if (waDirectLink) {
                waDirectLink.href = buildWaHref(text);
            }

            const reply = resolveBotReply(text);
            setTimeout(() => {
                appendMessage('bot', reply.text, reply.link);
            }, 220);
        };

        formEl.addEventListener('submit', (e) => {
            e.preventDefault();
            handleUserQuery(inputEl.value);
            inputEl.value = '';
        });

        quickChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                handleUserQuery(chip.dataset.query || chip.textContent);
            });
        });
    }

    // Global Helpers for AJAX Modules
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const toastEl = document.getElementById('ajaxToast');
    let toastTimer = null;

    const showToast = (message) => {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 3000);
    };

    const buildMenuCardNode = (menu) => {
        const article = document.createElement('article');
        article.className = 'card menu-card';

        const thumb = document.createElement('div');
        thumb.className = 'menu-thumb';
        const img = document.createElement('img');
        img.src = menu.photo_url;
        img.alt = menu.name;
        thumb.appendChild(img);

        const content = document.createElement('div');
        content.className = 'menu-card-content';

        const kicker = document.createElement('div');
        kicker.className = 'menu-kicker';
        kicker.textContent = `${menu.food_type} • ${menu.merchant_city}`;

        const title = document.createElement('h3');
        title.className = 'menu-title';
        title.textContent = menu.name;

        const merchantLine = document.createElement('div');
        merchantLine.className = 'menu-merchant-line';
        merchantLine.textContent = menu.merchant_name;

        const desc = document.createElement('p');
        desc.className = 'menu-desc';
        desc.textContent = menu.description;

        const metaRow = document.createElement('div');
        metaRow.className = 'menu-meta-row';

        const priceWrap = document.createElement('div');
        const priceTag = document.createElement('div');
        priceTag.className = 'price-tag';
        priceTag.textContent = menu.formatted_price;
        const priceUnit = document.createElement('div');
        priceUnit.className = 'price-unit';
        priceUnit.textContent = `Min. ${menu.min_portion} porsi`;
        priceWrap.append(priceTag, priceUnit);

        const actions = document.createElement('div');
        actions.style.display = 'flex';
        actions.style.gap = '6px';
        actions.style.flexWrap = 'wrap';

        const qvBtn = document.createElement('button');
        qvBtn.type = 'button';
        qvBtn.className = 'btn btn-outline btn-sm js-quick-view';
        qvBtn.dataset.url = menu.quick_view_url || `/ajax/menus/${menu.id}`;
        qvBtn.textContent = 'Lihat Cepat';

        const orderLink = document.createElement('a');
        orderLink.href = menu.order_url;
        orderLink.className = 'btn btn-primary btn-sm';
        orderLink.textContent = menu.order_label || 'Pesan';

        actions.append(qvBtn, orderLink);
        metaRow.append(priceWrap, actions);
        content.append(kicker, title, merchantLine, desc, metaRow);
        article.append(thumb, content);

        return article;
    };

    const renderEmptyMenuCard = (container) => {
        const card = document.createElement('div');
        card.className = 'card';
        card.style.gridColumn = '1 / -1';
        const body = document.createElement('div');
        body.className = 'card-body';
        body.style.textAlign = 'center';
        body.style.padding = '36px 20px';
        const h3 = document.createElement('h3');
        h3.style.margin = '0 0 6px';
        h3.style.color = 'var(--denim-900)';
        h3.textContent = 'Menu tidak ditemukan';
        const p = document.createElement('p');
        p.style.margin = '0';
        p.style.color = 'var(--text-muted)';
        p.textContent = 'Coba pilih kategori atau lokasi kota lainnya.';
        body.append(h3, p);
        card.appendChild(body);
        container.appendChild(card);
    };

    // 1. AJAX Menu Explorer on Home Page
    const homeExplorer = document.getElementById('homeAjaxExplorer');
    const homeGrid = document.getElementById('homeAjaxMenuGrid');
    if (homeExplorer && homeGrid) {
        const endpoint = homeExplorer.dataset.endpoint || '/katalog';
        const tabs = Array.from(homeExplorer.querySelectorAll('.category-tab'));
        const citySelect = document.getElementById('homeAjaxCity');
        let selectedFoodType = '';

        const loadHomeMenus = async () => {
            const params = new URLSearchParams();
            if (selectedFoodType) params.set('jenis_makanan', selectedFoodType);
            if (citySelect && citySelect.value) params.set('lokasi', citySelect.value);

            homeGrid.classList.add('is-loading-grid');
            try {
                const res = await fetch(`${endpoint}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const data = await res.json();

                homeGrid.innerHTML = '';
                if (!data.menus || data.menus.length === 0) {
                    renderEmptyMenuCard(homeGrid);
                } else {
                    data.menus.slice(0, 6).forEach((menu) => homeGrid.appendChild(buildMenuCardNode(menu)));
                }
            } catch (err) {
                showToast('Gagal memuat daftar menu. Silakan coba lagi.');
            } finally {
                homeGrid.classList.remove('is-loading-grid');
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                selectedFoodType = tab.dataset.foodType || '';
                loadHomeMenus();
            });
        });

        if (citySelect) {
            citySelect.addEventListener('change', loadHomeMenus);
        }
    }

    // 2. AJAX Live Filter on Catalog Page
    const catalogForm = document.getElementById('catalogAjaxForm');
    const catalogResults = document.getElementById('catalogAjaxResults');
    const catalogCountEl = document.getElementById('catalogMenuCount');
    if (catalogForm && catalogResults) {
        const endpoint = catalogForm.dataset.endpoint || '/katalog';
        const keywordInput = document.getElementById('q');
        const cityInput = document.getElementById('lokasi');
        const foodInput = document.getElementById('jenis_makanan');
        const priceInput = document.getElementById('max_harga');
        let debounceTimer = null;

        const runCatalogFilter = async () => {
            const params = new URLSearchParams();
            if (keywordInput?.value.trim()) params.set('q', keywordInput.value.trim());
            if (cityInput?.value) params.set('lokasi', cityInput.value);
            if (foodInput?.value) params.set('jenis_makanan', foodInput.value);
            if (priceInput?.value) params.set('max_harga', priceInput.value);

            const queryStr = params.toString();
            const targetUrl = queryStr ? `${endpoint}?${queryStr}` : endpoint;
            window.history.replaceState({}, '', targetUrl);

            catalogResults.classList.add('is-loading-grid');
            try {
                const res = await fetch(targetUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const data = await res.json();

                if (catalogCountEl) catalogCountEl.textContent = String(data.total ?? 0);
                catalogResults.innerHTML = '';

                const grid = document.createElement('div');
                grid.className = 'grid-3';
                grid.style.marginBottom = '28px';

                if (!data.menus || data.menus.length === 0) {
                    renderEmptyMenuCard(grid);
                } else {
                    data.menus.forEach((menu) => grid.appendChild(buildMenuCardNode(menu)));
                }
                catalogResults.appendChild(grid);
            } catch (err) {
                showToast('Gagal menyaring katalog.');
            } finally {
                catalogResults.classList.remove('is-loading-grid');
            }
        };

        catalogForm.addEventListener('submit', (e) => {
            e.preventDefault();
            runCatalogFilter();
        });

        [cityInput, foodInput].forEach((el) => {
            if (el) el.addEventListener('change', runCatalogFilter);
        });

        [keywordInput, priceInput].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(runCatalogFilter, 280);
            });
        });
    }

    // 3. AJAX Quick-View Modal with Live Portion Estimator
    const qvModal = document.getElementById('quickViewModal');
    if (qvModal) {
        const qvClose = document.getElementById('qvCloseBtn');
        const qvPhoto = document.getElementById('qvPhoto');
        const qvFoodType = document.getElementById('qvFoodType');
        const qvTitle = document.getElementById('qvTitle');
        const qvMerchant = document.getElementById('qvMerchant');
        const qvDesc = document.getElementById('qvDesc');
        const qvPrice = document.getElementById('qvPrice');
        const qvMinPortion = document.getElementById('qvMinPortion');
        const qvQtyInput = document.getElementById('qvQtyInput');
        const qvEstimateTotal = document.getElementById('qvEstimateTotal');
        const qvOrderBtn = document.getElementById('qvOrderBtn');
        const qvMerchantBtn = document.getElementById('qvMerchantBtn');
        let currentMenuPrice = 0;

        const updateQvEstimate = () => {
            const qty = Math.max(1, parseInt(qvQtyInput.value || '1', 10));
            qvEstimateTotal.textContent = 'Rp ' + (qty * currentMenuPrice).toLocaleString('id-ID');
        };

        const closeQv = () => {
            qvModal.classList.remove('is-open');
            qvModal.setAttribute('aria-hidden', 'true');
        };

        qvClose?.addEventListener('click', closeQv);
        qvModal.addEventListener('click', (e) => {
            if (e.target === qvModal) closeQv();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && qvModal.classList.contains('is-open')) closeQv();
        });
        qvQtyInput?.addEventListener('input', updateQvEstimate);

        document.addEventListener('click', async (e) => {
            const trigger = e.target.closest('.js-quick-view');
            if (!trigger) return;

            const url = trigger.dataset.url;
            if (!url) return;

            try {
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const data = await res.json();

                currentMenuPrice = Number(data.price || 0);
                qvPhoto.src = data.photo_url;
                qvPhoto.alt = data.name;
                qvFoodType.textContent = `${data.food_type} • ${data.merchant.city}`;
                qvTitle.textContent = data.name;
                qvMerchant.textContent = data.merchant.name;
                qvDesc.textContent = data.description;
                qvPrice.textContent = data.formatted_price;
                qvMinPortion.textContent = `Min. ${data.min_portion} porsi`;
                qvQtyInput.min = data.min_portion;
                qvQtyInput.value = Math.max(20, data.min_portion);
                qvOrderBtn.href = data.order_url;
                qvOrderBtn.textContent = data.order_label;
                qvMerchantBtn.href = data.merchant.url;
                updateQvEstimate();

                qvModal.classList.add('is-open');
                qvModal.setAttribute('aria-hidden', 'false');
            } catch (err) {
                showToast('Gagal memuat detail menu.');
            }
        });
    }

    // 4. AJAX Merchant Menu Availability Toggle
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-toggle-menu');
        if (!btn) return;

        const url = btn.dataset.url;
        if (!url) return;

        btn.disabled = true;
        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            btn.textContent = data.label;
            btn.classList.toggle('badge-success', Boolean(data.is_available));
            btn.classList.toggle('badge-danger', !data.is_available);
            showToast(data.message || 'Status menu diperbarui.');
        } catch (err) {
            showToast('Gagal mengubah status menu.');
        } finally {
            btn.disabled = false;
        }
    });

    // 5. AJAX Merchant Order Status & Payment Update
    const merchantOrderForm = document.getElementById('merchantOrderStatusForm');
    if (merchantOrderForm) {
        merchantOrderForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = merchantOrderForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const res = await fetch(merchantOrderForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(merchantOrderForm)
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal memperbarui status.');

                const badge = document.getElementById('merchantOrderStatusBadge');
                if (badge) {
                    badge.className = `badge badge-${data.status_tone}`;
                    badge.textContent = data.status_label;
                }
                const paymentSelect = document.getElementById('payment_status');
                if (paymentSelect && data.payment_status) {
                    paymentSelect.value = data.payment_status;
                }
                showToast(data.message || 'Status pesanan diperbarui.');
            } catch (err) {
                showToast('Gagal memperbarui status pesanan.');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
});
