import '../css/store.css';

document.addEventListener('DOMContentLoaded', () => {
    // Menu mobile
    const toggle = document.querySelector('[data-menu-toggle]');
    const nav = document.getElementById('main-nav');
    toggle?.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // Pesan "masuk keranjang" hilang sendiri
    const toast = document.querySelector('[data-toast]');
    if (toast) {
        const hide = () => toast.classList.add('is-hidden');
        toast.querySelector('[data-toast-close]')?.addEventListener('click', hide);
        setTimeout(hide, 6000);
    }

    // Select yang langsung mengirim form (urutkan produk, jumlah di keranjang)
    document.querySelectorAll('[data-autosubmit]').forEach((el) =>
        el.addEventListener('change', () => el.form?.submit())
    );

    // Cegah tombol "Buat pesanan" terkirim dua kali
    document.querySelectorAll('[data-once]').forEach((btn) =>
        btn.form?.addEventListener('submit', () => {
            btn.disabled = true;
            btn.textContent = 'Memproses…';
        })
    );

    // Salin nomor rekening
    document.querySelectorAll('[data-copy]').forEach((btn) =>
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copy);
                const old = btn.textContent;
                btn.textContent = 'Tersalin ✓';
                setTimeout(() => (btn.textContent = old), 1800);
            } catch (e) {
                btn.textContent = 'Salin manual ya';
            }
        })
    );

    // Keranjang: pilih produk yang mau di-checkout, ringkasan ikut berubah
    const summary = document.querySelector('[data-summary]');
    if (summary) {
        const boxes = [...document.querySelectorAll('[data-item]')];
        const all = document.querySelector('[data-select-all]');
        const btn = document.querySelector('[data-checkout-btn]');
        const rp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');
        const freeMin = Number(summary.dataset.shipFree);
        const KEY = 'cart-selected';

        // Ingat produk yang TIDAK dicentang saat halaman dimuat ulang (misalnya setelah ganti jumlah)
        try {
            const saved = JSON.parse(sessionStorage.getItem(KEY) || 'null');
            if (Array.isArray(saved)) boxes.forEach((b) => { b.checked = !saved.includes(b.value); });
        } catch (e) { /* abaikan */ }

        const sync = () => {
            const chosen = boxes.filter((b) => b.checked);
            const sub = chosen.reduce((t, b) => t + Number(b.dataset.subtotal), 0);
            summary.querySelector('[data-subtotal-out]').textContent = rp(sub);
            summary.querySelector('[data-selected-info]').textContent = chosen.length
                ? `${chosen.length} dari ${boxes.length} produk dipilih`
                : 'Belum ada produk yang dipilih';
            const hint = summary.querySelector('[data-free-hint]');
            hint.hidden = !(freeMin > 0 && sub > 0 && sub < freeMin);
            if (!hint.hidden) hint.textContent = `Belanja ${rp(freeMin - sub)} lagi untuk gratis ongkir.`;
            if (all) all.checked = chosen.length === boxes.length && boxes.length > 0;
            if (btn) {
                btn.disabled = chosen.length === 0;
                btn.textContent = chosen.length ? `Lanjut ke checkout (${chosen.length})` : 'Pilih produk dulu';
            }
            boxes.forEach((b) => b.closest('.cart-item')?.classList.toggle('is-unselected', !b.checked));
            try { sessionStorage.setItem(KEY, JSON.stringify(boxes.filter((b) => !b.checked).map((b) => b.value))); } catch (e) { /* abaikan */ }
        };

        boxes.forEach((b) => b.addEventListener('change', sync));
        all?.addEventListener('change', () => { boxes.forEach((b) => { b.checked = all.checked; }); sync(); });
        sync();
    }

    // Checkout: pilih alamat lain -> pratinjau alamat dan ONGKIR ikut berganti
    const addrSelect = document.querySelector('[data-address-select]');
    if (addrSelect) {
        const rp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');
        const box = document.querySelector('[data-checkout-summary]');
        const showAddr = () => {
            document.querySelectorAll('[data-addr]').forEach((el) => { el.hidden = el.dataset.addr !== addrSelect.value; });
            const ship = Number(addrSelect.selectedOptions[0]?.dataset.ship || 0);
            if (box) {
                box.querySelector('[data-ship-out]').textContent = ship === 0 ? 'Gratis' : rp(ship);
                box.querySelector('[data-total-out]').textContent = rp(Number(box.dataset.subtotal) + ship);
            }
        };
        addrSelect.addEventListener('change', showAddr);
        showAddr();
    }

    // Menu akun: tutup kalau klik di luar
    document.addEventListener('click', (e) => {
        document.querySelectorAll('.user-menu[open]').forEach((m) => { if (!m.contains(e.target)) m.removeAttribute('open'); });
    });

    // Ganti foto utama dari thumbnail
    const main = document.getElementById('gallery-main');
    document.querySelectorAll('[data-thumb]').forEach((b) =>
        b.addEventListener('click', () => { if (main) main.src = b.dataset.thumb; })
    );

    // Halaman produk: warna dan ukuran dipilih terpisah; foto, harga, dan stok ikut berubah
    const buy = document.querySelector('[data-buy]');
    const dataEl = document.getElementById('product-data');
    if (buy && dataEl) {
        const data = JSON.parse(dataEl.textContent);
        const V = data.variants;
        const state = { c: null, s: null };
        const priceEl = document.getElementById('price');
        const qty = document.getElementById('qty');
        const hint = document.getElementById('stock-hint');
        const addBtn = document.getElementById('add-btn');
        const vid = document.getElementById('variant-id');
        const cLabel = document.getElementById('c-label');
        const sLabel = document.getElementById('s-label');
        const mainImg = document.getElementById('gallery-main');
        const thumbs = document.getElementById('gallery-thumbs');
        const cBtns = [...buy.querySelectorAll('[data-c]')];
        const sBtns = [...buy.querySelectorAll('[data-s]')];
        const cap = data.max || 10;
        const rp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');
        const inStock = (v) => v.stock > 0;
        const fitsC = (v) => !data.showC || state.c === null || v.c === state.c;
        const fitsS = (v) => !data.showS || state.s === null || v.s === state.s;

        const current = () => {
            if ((data.showC && state.c === null) || (data.showS && state.s === null)) return null;
            return V.find((v) => (!data.showC || v.c === state.c) && (!data.showS || v.s === state.s)) || null;
        };

        // Galeri: foto warna yang dipilih; kalau warna itu tidak punya foto, kembali ke foto utama
        const setGallery = (list) => {
            if (!list || !list.length || !mainImg || !thumbs) return;
            mainImg.src = list[0];
            thumbs.innerHTML = '';
            if (list.length < 2) return;
            list.forEach((u, i) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('aria-label', 'Foto ' + (i + 1));
                const im = document.createElement('img');
                im.src = u; im.alt = '';
                b.appendChild(im);
                b.addEventListener('click', () => { mainImg.src = u; });
                thumbs.appendChild(b);
            });
        };

        const render = () => {
            cBtns.forEach((b) => {
                b.disabled = !V.some((v) => v.c === b.dataset.c && inStock(v));
                b.setAttribute('aria-pressed', state.c === b.dataset.c ? 'true' : 'false');
            });
            sBtns.forEach((b) => {
                b.disabled = !V.some((v) => v.s === b.dataset.s && inStock(v) && fitsC(v));
                b.setAttribute('aria-pressed', state.s === b.dataset.s ? 'true' : 'false');
            });
            if (cLabel) cLabel.textContent = state.c ?? 'belum dipilih';
            if (sLabel) sLabel.textContent = state.s ?? 'belum dipilih';

            const cur = current();
            vid.value = cur ? cur.id : '';

            const pool = cur ? [cur] : V.filter((v) => fitsC(v) && fitsS(v));
            const prices = pool.map((v) => v.price);
            if (prices.length) {
                const min = Math.min(...prices), max = Math.max(...prices);
                priceEl.textContent = min === max ? rp(min) : 'Mulai ' + rp(min);
            }

            const missing = [];
            if (data.showC && state.c === null) missing.push(data.labelC.toLowerCase());
            if (data.showS && state.s === null) missing.push('ukuran');

            if (cur) {
                hint.textContent = cur.stock < 1 ? 'Stok habis' : (cur.stock <= 5 ? `Sisa ${cur.stock}` : `Stok tersedia: ${cur.stock}`);
                qty.max = Math.max(1, Math.min(cur.stock, cap));
                if (Number(qty.value) > Number(qty.max)) qty.value = qty.max;
            } else {
                hint.textContent = missing.length ? `Pilih ${missing.join(' dan ')} dulu` : '';
                qty.max = cap;
            }

            if (addBtn) {
                addBtn.disabled = !cur || cur.stock < 1;
                addBtn.textContent = !cur ? `Pilih ${missing.join(' & ')}` : (cur.stock < 1 ? 'Stok habis' : 'Masukkan keranjang');
                if (!V.some(inStock)) addBtn.textContent = 'Stok habis';
            }
        };

        cBtns.forEach((b) => b.addEventListener('click', () => {
            state.c = state.c === b.dataset.c ? null : b.dataset.c;
            // Ukuran yang tidak tersedia di warna ini otomatis dilepas
            if (state.s !== null && !V.some((v) => v.s === state.s && fitsC(v) && inStock(v))) state.s = null;
            setGallery((state.c && data.byColor[state.c]) || data.general);
            render();
        }));
        sBtns.forEach((b) => b.addEventListener('click', () => {
            state.s = state.s === b.dataset.s ? null : b.dataset.s;
            render();
        }));

        buy.querySelectorAll('[data-step]').forEach((b) =>
            b.addEventListener('click', () => {
                const next = Number(qty.value || 1) + Number(b.dataset.step);
                qty.value = Math.min(Number(qty.max), Math.max(1, next));
            })
        );
        qty.addEventListener('change', () => {
            qty.value = Math.min(Number(qty.max), Math.max(1, Number(qty.value) || 1));
        });

        // Pilihan otomatis kalau memang cuma ada satu; pulihkan pilihan setelah form gagal dikirim
        const colorsList = [...new Set(V.map((v) => v.c).filter(Boolean))];
        const sizesList = [...new Set(V.map((v) => v.s).filter(Boolean))];
        if (data.showC && colorsList.length === 1) state.c = colorsList[0];
        if (data.showS && sizesList.length === 1) state.s = sizesList[0];
        const preset = V.find((v) => String(v.id) === String(vid.value));
        if (preset) { state.c = preset.c; state.s = preset.s; }
        if (state.c && data.byColor[state.c]) setGallery(data.byColor[state.c]);
        render();
    }
});
