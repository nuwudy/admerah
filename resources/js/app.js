import './bootstrap';

const STORAGE_KEY = 'admerah_bag_v1';

const formatINR = (amount) => {
    return '₹' + Number(amount).toLocaleString('en-IN');
};

class AdmerahStore {
    constructor() {
        this.items = this.load();
        this.initUI();
        this.renderBag();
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

    add(product) {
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
        this.openDrawer();
        this.showToast(`Added "${product.name}" to your bag`);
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
        }, 3200);
    }

    renderBag() {
        const badges = document.querySelectorAll('[data-bag-count]');
        const count = this.totalCount();
        badges.forEach((el) => {
            el.textContent = count;
            el.classList.toggle('opacity-0', count === 0);
        });

        const container = document.getElementById('bag-items');
        const emptyState = document.getElementById('bag-empty');
        const footer = document.getElementById('bag-footer');
        const subtotalEl = document.getElementById('bag-subtotal');
        const shippingNote = document.getElementById('bag-shipping-note');

        if (!container || !emptyState || !footer) return;

        if (this.items.length === 0) {
            container.innerHTML = '';
            emptyState.classList.remove('hidden');
            footer.classList.add('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        footer.classList.remove('hidden');

        const sub = this.subtotal();
        if (subtotalEl) subtotalEl.textContent = formatINR(sub);
        if (shippingNote) {
            if (sub >= 1999) {
                shippingNote.innerHTML = '<span class="text-gold-300">Complimentary Express White-Glove Delivery unlocked</span>';
            } else {
                shippingNote.textContent = `Add ${formatINR(1999 - sub)} more for complimentary express delivery`;
            }
        }

        container.innerHTML = this.items
            .map(
                (item, idx) => `
            <div class="flex gap-4 py-4 border-b border-gold-400/15">
                <a href="/product/${item.slug}" class="w-20 h-24 shrink-0 overflow-hidden rounded border border-gold-400/20 bg-obsidian-800">
                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover" />
                </a>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <a href="/product/${item.slug}" class="font-serif text-base text-ivory-100 hover:text-gold-300 transition truncate">${item.name}</a>
                        <button type="button" data-bag-remove="${idx}" class="text-ivory-400 hover:text-gold-300 text-xs uppercase tracking-wider" aria-label="Remove item">✕</button>
                    </div>
                    <p class="text-xs text-ivory-400 mt-0.5">${item.variant}</p>
                    <div class="flex items-center justify-between mt-3">
                        <div class="inline-flex items-center border border-gold-400/25 rounded">
                            <button type="button" data-bag-dec="${idx}" class="px-2.5 py-1 text-xs text-ivory-200 hover:text-gold-300">−</button>
                            <span class="px-2.5 py-1 text-xs text-ivory-100">${item.qty}</span>
                            <button type="button" data-bag-inc="${idx}" class="px-2.5 py-1 text-xs text-ivory-200 hover:text-gold-300">+</button>
                        </div>
                        <span class="text-sm font-medium text-gold-300">${formatINR(item.price * item.qty)}</span>
                    </div>
                </div>
            </div>`
            )
            .join('');
    }

    initUI() {
        document.addEventListener('click', (e) => {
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

            if (e.target.closest('[data-checkout-btn]')) {
                e.preventDefault();
                if (this.items.length === 0) return;
                const total = formatINR(this.subtotal());
                this.clear();
                this.closeDrawer();
                this.showToast(`Concierge order received (${total}). Thank you for choosing ADMERAH.`);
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
