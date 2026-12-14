<div class="modal-backdrop no-print" id="quickViewModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
    <div class="modal-card">
        <button type="button" class="modal-close" id="qvCloseBtn" aria-label="Tutup pratinjau">&times;</button>
        <div class="modal-grid">
            <div class="modal-photo-wrap">
                <img id="qvPhoto" src="" alt="Foto menu">
            </div>
            <div class="modal-body">
                <div class="menu-kicker" id="qvFoodType"></div>
                <h2 class="modal-title" id="qvTitle">Memuat menu...</h2>
                <div class="menu-merchant-line" id="qvMerchant"></div>
                <p class="modal-desc" id="qvDesc"></p>

                <div class="modal-price-box">
                    <div>
                        <div class="price-tag" id="qvPrice">Rp 0</div>
                        <div class="price-unit" id="qvMinPortion">Min. 10 porsi</div>
                    </div>
                    <div class="modal-calc">
                        <label for="qvQtyInput" style="font-size:0.75rem; font-weight:700; color:var(--denim-900); display:block; margin-bottom:3px;">Simulasi Porsi</label>
                        <input type="number" id="qvQtyInput" class="form-control" min="1" value="20" style="width:96px; padding:6px 10px;">
                    </div>
                </div>

                <div class="modal-estimate-row">
                    <span>Estimasi Total Tagihan</span>
                    <strong id="qvEstimateTotal" style="color:var(--crimson-600); font-size:1.08rem;">Rp 0</strong>
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
                    <a href="#" id="qvOrderBtn" class="btn btn-accent" style="flex:1;">Lanjut Pesan</a>
                    <a href="#" id="qvMerchantBtn" class="btn btn-outline">Profil Katering</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ajax-toast no-print" id="ajaxToast" role="status" aria-live="polite"></div>
