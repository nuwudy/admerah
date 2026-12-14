import './bootstrap';

const STORAGE_KEY = 'admerah_bag_v1';

const formatINR = (amount) => {
    return '₹' + Number(amount).toLocaleString('en-IN');
};

class AdmerahStore {
    constructor() {
        this.items = this.load();
        this.activeFeedCategory = 'all';
        this.activeFeedGender = 'all';
        this.qvProduct = null;
        this.qvVariant = 'Standard';

        this.initUI();
        this.renderBag();
        if (!window.__ADMERAH_STORE_FEED_BOUND) {
            this.initSwipeCards();
            this.initFeedFilters();
            this.initQuickView();
        }
        this.initScrollReveal();
        this.initNavbarScroll();
        this.initNewsletter();
    }

    load() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch {
            return [];
        }
    }

    save() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(this.items));
        } catch {
            // ignore storage errors
        }
    }

    add(product, { openDrawerOnAdd = true } = {}) {
        const variant = product.variant || 'Standard';
        const existing = this.items.find(
            (item) => item.slug === product.slug && item.variant === variant
        );

        if (existing) {
            existing.qty += Number(product.qty || 1);
        } else {
            this.items.push({
                slug: product.slug,
                name: product.name,
                price: Number(product.price),
                image: product.image,
                category: product.category || '',
                variant,
                qty: Number(product.qty || 1),
            });
        }

        this.save();
        this.renderBag();
        this.pulseLiveBasket();

        // On desktop split-screen, the right basket is already visible — no need to cover it with the slide-over drawer
        const hasLivePanel = !!document.getElementById('live-basket-panel') && window.innerWidth >= 1024;
        if (openDrawerOnAdd && !hasLivePanel) {
            this.openDrawer();
        }
        this.showToast(`Added "${product.name}" to your basket`);
    }

    pulseLiveBasket() {
        const panel = document.getElementById('live-basket-panel');
        if (panel) {
            panel.classList.remove('basket-pulse');
            void panel.offsetWidth;
            panel.classList.add('basket-pulse');
        }
    }

    updateQty(index, delta) {
        if (!this.items[index]) return;
        this.items[index].qty += delta;
        if (this.items[index].qty <= 0) {
            this.items.splice(index, 1);
        }
        this.save();
        this.renderBag();
    }

    remove(index) {
        this.items.splice(index, 1);
        this.save();
        this.renderBag();
    }

    clear() {
        this.items = [];
        this.save();
        this.renderBag();
    }

    totalCount() {
        return this.items.reduce((sum, item) => sum + item.qty, 0);
    }

    subtotal() {
        return this.items.reduce((sum, item) => sum + item.price * item.qty, 0);
    }

    openDrawer() {
        const drawer = document.getElementById('bag-drawer');
        const backdrop = document.getElementById('bag-backdrop');
        if (!drawer || !backdrop) return;
        backdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            drawer.classList.remove('translate-x-full');
        });
        document.body.style.overflow = 'hidden';
    }

    closeDrawer() {
        const drawer = document.getElementById('bag-drawer');
        const backdrop = document.getElementById('bag-backdrop');
        if (!drawer || !backdrop) return;
        backdrop.classList.add('opacity-0');
        drawer.classList.add('translate-x-full');
        setTimeout(() => {
            backdrop.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    openSearch() {
        const modal = document.getElementById('search-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            const input = modal.querySelector('input[name="q"]');
            if (input) input.focus();
        });
        document.body.style.overflow = 'hidden';
    }

    closeSearch() {
        const modal = document.getElementById('search-modal');
        if (!modal) return;
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 250);
    }

    toggleMobileMenu(forceClose = false) {
        const menu = document.getElementById('mobile-menu');
        if (!menu) return;
        if (forceClose) {
            menu.classList.add('hidden');
            return;
        }
        menu.classList.toggle('hidden');
    }

    showToast(message) {
        const toast = document.getElementById('admerah-toast');
        const text = document.getElementById('admerah-toast-text');
        if (!toast || !text) return;
        text.textContent = message;
        toast.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
        clearTimeout(this._toastTimer);
        this._toastTimer = setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
        }, 2800);
    }

    renderBagItemHTML(item, idx, compact = false) {
        return `
            <div class="flex gap-3 ${compact ? 'py-3' : 'py-4'} border-b border-gold-400/15">
                <a href="/product/${item.slug}" class="${compact ? 'w-14 h-16' : 'w-20 h-24'} shrink-0 overflow-hidden rounded-lg border border-gold-400/25 bg-obsidian-800">
                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover" />
                </a>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <a href="/product/${item.slug}" class="font-serif ${compact ? 'text-sm' : 'text-base'} text-ivory-100 hover:text-gold-300 transition truncate">${item.name}</a>
                        <button type="button" data-bag-remove="${idx}" class="text-ivory-400 hover:text-gold-300 text-xs cursor-pointer" aria-label="Remove item">✕</button>
                    </div>
                    <p class="text-[11px] text-ivory-400 truncate mt-0.5">${item.variant}</p>
                    <div class="flex items-center justify-between mt-2">
                        <div class="inline-flex items-center border border-gold-400/25 rounded">
                            <button type="button" data-bag-dec="${idx}" class="px-2 py-0.5 text-xs text-ivory-200 hover:text-gold-300 cursor-pointer">−</button>
                            <span class="px-2 py-0.5 text-xs text-ivory-100">${item.qty}</span>
                            <button type="button" data-bag-inc="${idx}" class="px-2 py-0.5 text-xs text-ivory-200 hover:text-gold-300 cursor-pointer">+</button>
                        </div>
                        <span class="text-sm font-medium text-gold-300">${formatINR(item.price * item.qty)}</span>
                    </div>
                </div>
            </div>`;
    }

    renderBag() {
        const count = this.totalCount();
        const sub = this.subtotal();
        const shipping = sub === 0 ? 0 : sub >= 1999 ? 0 : 99;
        const total = sub + shipping;

        // 1. Update all count badges
        document.querySelectorAll('[data-bag-count]').forEach((el) => {
            el.textContent = count;
            if (el.closest('#main-navbar')) {
                el.classList.toggle('opacity-0', count === 0);
            }
        });

        // 2. Slide-over Bag Drawer (mobile & inner pages)
        const drawerItems = document.getElementById('bag-items');
        const drawerEmpty = document.getElementById('bag-empty');
        const drawerFooter = document.getElementById('bag-footer');
        const drawerSubtotal = document.getElementById('bag-subtotal');
        const drawerShipping = document.getElementById('bag-shipping-note');

        if (drawerItems && drawerEmpty && drawerFooter) {
            if (this.items.length === 0) {
                drawerItems.innerHTML = '';
                drawerEmpty.classList.remove('hidden');
                drawerFooter.classList.add('hidden');
            } else {
                drawerEmpty.classList.add('hidden');
                drawerFooter.classList.remove('hidden');
                if (drawerSubtotal) drawerSubtotal.textContent = formatINR(sub);
                if (drawerShipping) {
                    drawerShipping.innerHTML =
                        sub >= 1999
                            ? '<span class="text-gold-300">Complimentary Express Delivery unlocked</span>'
                            : `Add ${formatINR(1999 - sub)} more for free shipping`;
                }
                drawerItems.innerHTML = this.items.map((item, idx) => this.renderBagItemHTML(item, idx, false)).join('');
            }
        }

        // 3. Persistent Right-Side Desktop Basket Panel (70/30 Split)
        const liveItems = document.getElementById('live-basket-items');
        const liveEmpty = document.getElementById('live-basket-empty');
        const liveFooter = document.getElementById('live-basket-footer');
        const liveClear = document.getElementById('live-basket-clear');
        const liveShipping = document.getElementById('live-basket-shipping');

        if (liveItems && liveEmpty && liveFooter) {
            if (this.items.length === 0) {
                liveItems.innerHTML = '';
                liveEmpty.classList.remove('hidden');
                liveFooter.classList.add('hidden');
                if (liveClear) liveClear.classList.add('hidden');
                if (liveShipping) liveShipping.textContent = 'Swipe any product right to drop it here';
            } else {
                liveEmpty.classList.add('hidden');
                liveFooter.classList.remove('hidden');
                if (liveClear) liveClear.classList.remove('hidden');
                if (liveShipping) {
                    liveShipping.innerHTML =
                        sub >= 1999
                            ? '<span class="text-gold-300">✦ Free Express Delivery unlocked</span>'
                            : `Add ${formatINR(1999 - sub)} more for free shipping`;
                }
                liveItems.innerHTML = this.items.map((item, idx) => this.renderBagItemHTML(item, idx, true)).join('');

                const elSub = document.getElementById('live-basket-subtotal');
                const elShip = document.getElementById('live-basket-ship-cost');
                const elTot = document.getElementById('live-basket-total');
                if (elSub) elSub.textContent = formatINR(sub);
                if (elShip) elShip.textContent = shipping === 0 ? 'Free (₹0)' : formatINR(shipping);
                if (elTot) elTot.textContent = formatINR(total);
            }
        }

        // 4. Mobile Bottom Live Basket Dock (Option A)
        const dockThumbs = document.getElementById('mobile-dock-thumbs');
        const dockTitle = document.getElementById('mobile-dock-title');
        const dockSub = document.getElementById('mobile-dock-sub');
        const dockCta = document.getElementById('mobile-dock-cta');
        const dockOpenBtn = document.getElementById('mobile-dock-open-btn');

        if (dockThumbs && dockTitle && dockSub) {
            if (this.items.length === 0) {
                dockThumbs.innerHTML = '<div class="w-10 h-10 rounded-lg border border-gold-400/35 bg-obsidian-900 flex items-center justify-center text-gold-300 text-sm">🛍</div>';
                dockTitle.textContent = 'Your Basket (0)';
                dockSub.textContent = 'Swipe right on any product to add';
                if (dockCta) dockCta.classList.add('hidden');
                if (dockOpenBtn) dockOpenBtn.classList.remove('hidden');
            } else {
                const previewThumbs = this.items
                    .slice(0, 3)
                    .map(
                        (it) =>
                            `<img src="${it.image}" alt="${it.name}" class="w-10 h-10 rounded-lg object-cover border-2 border-obsidian-950 ring-1 ring-gold-400/50 bg-obsidian-900">`
                    )
                    .join('');
                dockThumbs.innerHTML = previewThumbs;
                dockTitle.textContent = `${count} ${count === 1 ? 'Item' : 'Items'} · ${formatINR(total)}`;
                dockSub.textContent = 'Tap to view basket or checkout';
                if (dockCta) dockCta.classList.remove('hidden');
                if (dockOpenBtn) dockOpenBtn.classList.add('hidden');
            }
        }
    }

    initSwipeCards() {
        const wraps = document.querySelectorAll('.swipe-card-wrap');
        if (!wraps.length) return;

        wraps.forEach((wrap) => {
            const card = wrap.querySelector('.swipe-card-inner');
            if (!card) return;

            let startX = 0;
            let startY = 0;
            let dx = 0;
            let isTracking = false;
            let isHorizontal = false;

            const onStart = (clientX, clientY, target) => {
                if (target.closest('button, a, input, select')) return;
                startX = clientX;
                startY = clientY;
                dx = 0;
                isTracking = true;
                isHorizontal = false;
            };

            const onMove = (clientX, clientY, e) => {
                if (!isTracking) return;
                const moveX = clientX - startX;
                const moveY = clientY - startY;

                if (!isHorizontal) {
                    if (Math.abs(moveY) > 14 && Math.abs(moveY) > Math.abs(moveX)) {
                        isTracking = false;
                        return;
                    }
                    if (moveX > 16 && Math.abs(moveX) > Math.abs(moveY)) {
                        isHorizontal = true;
                        wrap.classList.add('is-swiping');
                    }
                }

                if (isHorizontal) {
                    if (e && e.cancelable) e.preventDefault();
                    dx = Math.max(0, Math.min(moveX, 170));
                    card.style.transform = `translateX(${dx}px)`;
                }
            };

            const onEnd = () => {
                if (!isTracking) return;
                isTracking = false;
                wrap.classList.remove('is-swiping');

                if (isHorizontal && dx >= 80) {
                    card.style.transform = 'translateX(120px)';
                    setTimeout(() => {
                        card.style.transform = '';
                    }, 180);

                    this.add(
                        {
                            slug: wrap.dataset.slug,
                            name: wrap.dataset.name,
                            price: wrap.dataset.price,
                            image: wrap.dataset.image,
                            category: wrap.dataset.categoryLabel,
                            variant: wrap.dataset.variant || 'Standard',
                            qty: 1,
                        },
                        { openDrawerOnAdd: false }
                    );
                } else {
                    card.style.transform = '';
                }
            };

            // Touch events (Mobile)
            card.addEventListener('touchstart', (e) => onStart(e.touches[0].clientX, e.touches[0].clientY, e.target), { passive: true });
            card.addEventListener('touchmove', (e) => onMove(e.touches[0].clientX, e.touches[0].clientY, e), { passive: false });
            card.addEventListener('touchend', onEnd);
            card.addEventListener('touchcancel', onEnd);

            // Mouse drag events (Desktop)
            card.addEventListener('mousedown', (e) => {
                if (e.button !== 0) return;
                onStart(e.clientX, e.clientY, e.target);
            });
            window.addEventListener('mousemove', (e) => onMove(e.clientX, e.clientY, e));
            window.addEventListener('mouseup', onEnd);
        });
    }

    initFeedFilters() {
        const items = document.querySelectorAll('[data-feed-item]');
        if (!items.length) return;

        const applyFilter = () => {
            let visible = 0;
            items.forEach((el) => {
                const matchCat = this.activeFeedCategory === 'all' || el.dataset.category === this.activeFeedCategory;
                const matchGender =
                    this.activeFeedGender === 'all' ||
                    el.dataset.gender === this.activeFeedGender ||
                    el.dataset.gender === 'unisex';
                const show = matchCat && matchGender;
                el.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            const empty = document.getElementById('feed-empty-state');
            if (empty) empty.classList.toggle('hidden', visible > 0);
        };

        document.addEventListener('click', (e) => {
            const catBtn = e.target.closest('[data-feed-cat]');
            if (catBtn) {
                this.activeFeedCategory = catBtn.dataset.feedCat;
                document.querySelectorAll('.feed-cat-btn').forEach((b) => {
                    const active = b.dataset.feedCat === this.activeFeedCategory;
                    b.classList.toggle('bg-gold-gradient', active);
                    b.classList.toggle('text-obsidian-950', active);
                    b.classList.toggle('border-gold-400', active);
                    b.classList.toggle('font-semibold', active);
                    b.classList.toggle('border-gold-400/25', !active);
                    b.classList.toggle('text-ivory-300', !active);
                });
                applyFilter();
                return;
            }

            const genBtn = e.target.closest('[data-feed-gender]');
            if (genBtn) {
                this.activeFeedGender = genBtn.dataset.feedGender;
                document.querySelectorAll('.feed-gender-btn').forEach((b) => {
                    const active = b.dataset.feedGender === this.activeFeedGender;
                    b.classList.toggle('bg-gold-400/20', active);
                    b.classList.toggle('text-gold-200', active);
                    b.classList.toggle('text-ivory-400', !active);
                });
                applyFilter();
            }
        });
    }

    initQuickView() {
        const modal = document.getElementById('product-quickview-modal');
        if (!modal || !Array.isArray(window.ADMERAH_PRODUCTS)) return;

        const openQV = (slug) => {
            const p = window.ADMERAH_PRODUCTS.find((item) => item.slug === slug);
            if (!p) return;

            this.qvProduct = p;
            this.qvVariant = (p.variants && p.variants[0]) || 'Standard';

            document.getElementById('qv-main-img').src = p.image;
            document.getElementById('qv-main-img').alt = p.name;
            document.getElementById('qv-category').textContent = `${p.category_label} · ${p.gender}`;
            document.getElementById('qv-name').textContent = p.name;
            document.getElementById('qv-subtitle').textContent = p.subtitle || '';
            document.getElementById('qv-price').textContent = formatINR(p.price);
            document.getElementById('qv-compare').textContent = p.compare_price && p.compare_price > p.price ? formatINR(p.compare_price) : '';
            document.getElementById('qv-description').textContent = p.short_description || '';
            document.getElementById('qv-full-link').href = `/product/${p.slug}`;

            const gallery = p.gallery && p.gallery.length ? p.gallery : [p.image];
            document.getElementById('qv-thumbs').innerHTML = gallery
                .map(
                    (img, i) => `
                    <button type="button" data-qv-thumb="${img}" class="w-16 h-16 rounded-lg overflow-hidden border-2 shrink-0 cursor-pointer ${i === 0 ? 'border-gold-400' : 'border-gold-400/20 opacity-75 hover:opacity-100'}">
                        <img src="${img}" alt="" class="w-full h-full object-cover">
                    </button>`
                )
                .join('');

            const variants = p.variants && p.variants.length ? p.variants : ['Standard'];
            document.getElementById('qv-variants').innerHTML = variants
                .map(
                    (v, i) => `
                    <button type="button" data-qv-variant="${v}" class="px-3.5 py-1.5 rounded-full text-xs border cursor-pointer transition ${i === 0 ? 'border-gold-400 bg-gold-400/15 text-gold-200' : 'border-gold-400/20 text-ivory-300 hover:border-gold-400/50'}">${v}</button>`
                )
                .join('');

            const notesWrap = document.getElementById('qv-notes-wrap');
            const notesEl = document.getElementById('qv-notes');
            if (p.notes && Object.keys(p.notes).length) {
                notesWrap.classList.remove('hidden');
                notesEl.innerHTML = Object.entries(p.notes)
                    .map(([k, v]) => `<p><strong class="text-gold-200">${k}:</strong> ${v}</p>`)
                    .join('');
            } else {
                notesWrap.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        const closeQV = () => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        };

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-quickview]');
            if (trigger) {
                e.preventDefault();
                openQV(trigger.dataset.openQuickview);
                return;
            }
            if (e.target.id === 'qv-close' || e.target === modal) {
                closeQV();
                return;
            }
            const thumb = e.target.closest('[data-qv-thumb]');
            if (thumb) {
                document.getElementById('qv-main-img').src = thumb.dataset.qvThumb;
                document.querySelectorAll('[data-qv-thumb]').forEach((t) => {
                    t.classList.toggle('border-gold-400', t === thumb);
                    t.classList.toggle('border-gold-400/20', t !== thumb);
                    t.classList.toggle('opacity-75', t !== thumb);
                });
                return;
            }
            const vBtn = e.target.closest('[data-qv-variant]');
            if (vBtn) {
                this.qvVariant = vBtn.dataset.qvVariant;
                document.querySelectorAll('[data-qv-variant]').forEach((b) => {
                    const active = b === vBtn;
                    b.classList.toggle('border-gold-400', active);
                    b.classList.toggle('bg-gold-400/15', active);
                    b.classList.toggle('text-gold-200', active);
                    b.classList.toggle('border-gold-400/20', !active);
                    b.classList.toggle('text-ivory-300', !active);
                });
                return;
            }
            if (e.target.id === 'qv-add-btn' && this.qvProduct) {
                this.add(
                    {
                        slug: this.qvProduct.slug,
                        name: this.qvProduct.name,
                        price: this.qvProduct.price,
                        image: document.getElementById('qv-main-img').src || this.qvProduct.image,
                        category: this.qvProduct.category_label,
                        variant: this.qvVariant,
                        qty: 1,
                    },
                    { openDrawerOnAdd: false }
                );
                closeQV();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeQV();
            }
        });
    }

    initUI() {
        document.addEventListener('click', (e) => {
            // Feed Card Image Variation Click
            const varImg = e.target.closest('[data-card-variation]');
            if (varImg) {
                const wrap = varImg.closest('.swipe-card-wrap');
                if (wrap) {
                    const mainImg = wrap.querySelector('[data-card-main-img]');
                    if (mainImg) mainImg.src = varImg.dataset.cardVariation;
                    wrap.dataset.image = varImg.dataset.cardVariation;
                    wrap.querySelectorAll('[data-card-variation]').forEach((b) => {
                        const active = b === varImg;
                        b.classList.toggle('border-gold-400', active);
                        b.classList.toggle('border-gold-400/20', !active);
                        b.classList.toggle('opacity-70', !active);
                    });
                }
                return;
            }

            // Feed Card Variant Pill Click
            const cardVar = e.target.closest('[data-card-variant-btn]');
            if (cardVar) {
                const wrap = cardVar.closest('.swipe-card-wrap');
                if (wrap) {
                    wrap.dataset.variant = cardVar.dataset.cardVariantBtn;
                    wrap.querySelectorAll('[data-card-variant-btn]').forEach((b) => {
                        const active = b === cardVar;
                        b.classList.toggle('border-gold-400', active);
                        b.classList.toggle('bg-gold-400/15', active);
                        b.classList.toggle('text-gold-200', active);
                        b.classList.toggle('border-gold-400/20', !active);
                        b.classList.toggle('text-ivory-300', !active);
                    });
                }
                return;
            }

            // Feed Card "+ Add to Basket" Button (skip if inline store script already bound)
            const feedAdd = e.target.closest('[data-feed-add-btn]');
            if (feedAdd) {
                if (window.__ADMERAH_STORE_FEED_BOUND) return;
                const wrap = feedAdd.closest('.swipe-card-wrap');
                if (wrap) {
                    this.add(
                        {
                            slug: wrap.dataset.slug,
                            name: wrap.dataset.name,
                            price: wrap.dataset.price,
                            image: wrap.dataset.image,
                            category: wrap.dataset.categoryLabel,
                            variant: wrap.dataset.variant || 'Standard',
                            qty: 1,
                        },
                        { openDrawerOnAdd: false }
                    );
                }
                return;
            }

            // Live Basket Clear Button
            if (e.target.id === 'live-basket-clear') {
                this.clear();
                this.showToast('Basket cleared');
                return;
            }

            // Standard Add to Bag Buttons (Product Detail / Collections)
            const addBtn = e.target.closest('[data-add-to-bag]');
            if (addBtn) {
                e.preventDefault();
                const variantSelect = document.querySelector('[data-selected-variant]');
                const qtyInput = document.querySelector('[data-product-qty]');
                this.add({
                    slug: addBtn.dataset.slug,
                    name: addBtn.dataset.name,
                    price: addBtn.dataset.price,
                    image: addBtn.dataset.image,
                    category: addBtn.dataset.category,
                    variant: addBtn.dataset.variant || (variantSelect ? variantSelect.value : 'Standard'),
                    qty: qtyInput ? Number(qtyInput.value || 1) : 1,
                });
                return;
            }

            if (e.target.closest('[data-open-bag]')) {
                e.preventDefault();
                this.openDrawer();
                return;
            }

            if (e.target.closest('[data-close-bag]') || e.target.id === 'bag-backdrop') {
                e.preventDefault();
                this.closeDrawer();
                return;
            }

            if (e.target.closest('[data-open-search]')) {
                e.preventDefault();
                this.openSearch();
                return;
            }

            if (e.target.closest('[data-close-search]') || e.target.id === 'search-modal') {
                e.preventDefault();
                this.closeSearch();
                return;
            }

            if (e.target.closest('[data-toggle-mobile]')) {
                e.preventDefault();
                this.toggleMobileMenu();
                return;
            }

            const inc = e.target.closest('[data-bag-inc]');
            if (inc) {
                this.updateQty(Number(inc.dataset.bagInc), 1);
                return;
            }

            const dec = e.target.closest('[data-bag-dec]');
            if (dec) {
                this.updateQty(Number(dec.dataset.bagDec), -1);
                return;
            }

            const rem = e.target.closest('[data-bag-remove]');
            if (rem) {
                this.remove(Number(rem.dataset.bagRemove));
                return;
            }

            const variantPill = e.target.closest('[data-variant-pill]');
            if (variantPill) {
                const group = variantPill.closest('[data-variant-group]');
                if (group) {
                    group.querySelectorAll('[data-variant-pill]').forEach((btn) => {
                        btn.classList.remove('border-gold-400', 'bg-gold-400/15', 'text-gold-200');
                        btn.classList.add('border-gold-400/20', 'text-ivory-300');
                    });
                    variantPill.classList.remove('border-gold-400/20', 'text-ivory-300');
                    variantPill.classList.add('border-gold-400', 'bg-gold-400/15', 'text-gold-200');
                    const hidden = document.querySelector('[data-selected-variant]');
                    if (hidden) hidden.value = variantPill.dataset.variantPill;
                }
            }

            const thumb = e.target.closest('[data-gallery-thumb]');
            if (thumb) {
                const mainImg = document.getElementById('product-main-image');
                if (mainImg) {
                    mainImg.src = thumb.dataset.galleryThumb;
                }
                document.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
                    t.classList.remove('border-gold-400');
                    t.classList.add('border-gold-400/20');
                });
                thumb.classList.remove('border-gold-400/20');
                thumb.classList.add('border-gold-400');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeDrawer();
                this.closeSearch();
                this.toggleMobileMenu(true);
            }
        });
    }

    initScrollReveal() {
        const els = document.querySelectorAll('.reveal-fade');
        if (!('IntersectionObserver' in window) || els.length === 0) {
            els.forEach((el) => el.classList.add('is-visible'));
            return;
        }
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );
        els.forEach((el) => observer.observe(el));
    }

    initNavbarScroll() {
        const nav = document.getElementById('main-navbar');
        if (!nav) return;
        const onScroll = () => {
            if (window.scrollY > 36) {
                nav.classList.add('glass-obsidian', 'border-gold-400/20', 'shadow-2xl');
                nav.classList.remove('bg-transparent', 'border-transparent');
            } else {
                nav.classList.remove('glass-obsidian', 'border-gold-400/20', 'shadow-2xl');
                nav.classList.add('bg-transparent', 'border-transparent');
            }
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    initNewsletter() {
        const form = document.getElementById('newsletter-form');
        if (!form) return;
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const btn = form.querySelector('button[type="submit"]');
            const msg = document.getElementById('newsletter-feedback');
            if (btn) btn.disabled = true;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });
                const data = await res.json();
                if (res.ok) {
                    if (msg) {
                        msg.textContent = data.message;
                        msg.className = 'mt-3 text-xs tracking-wide text-gold-300';
                    }
                    form.reset();
                    this.showToast('Welcome to the ADMERAH Private Circle.');
                } else {
                    if (msg) {
                        msg.textContent = data.message || 'Please enter a valid email address.';
                        msg.className = 'mt-3 text-xs tracking-wide text-amber-400';
                    }
                }
            } catch {
                if (msg) {
                    msg.textContent = 'Unable to subscribe right now. Please try again.';
                    msg.className = 'mt-3 text-xs tracking-wide text-amber-400';
                }
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.Admerah = new AdmerahStore();
});
