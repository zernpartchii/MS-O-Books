/* ==========================================================================
   MS-O-Books storefront behaviour (vanilla JS, Bootstrap 5 bundle required)
   Every feature degrades to a normal form post / link when JS is off.
   ========================================================================== */
(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const isGuest = document.body.dataset.auth === 'guest';
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    /* ----------------------------------------------------------------------
       Toasts
       ---------------------------------------------------------------------- */
    const toastStack = $('#toastStack');
    const icons = { success: 'bi-check-circle-fill', error: 'bi-exclamation-circle-fill', info: 'bi-info-circle-fill' };

    function toast(message, type = 'success', extraHtml = '') {
        if (!toastStack || !message) return;
        const el = document.createElement('div');
        el.className = `toast-msg ${type}`;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        el.innerHTML = `<i class="bi ${icons[type] || icons.info} lead-icon" aria-hidden="true"></i>
            <div><div class="msg"></div>${extraHtml}</div>
            <button type="button" class="close" aria-label="Dismiss"><i class="bi bi-x-lg"></i></button>`;
        el.querySelector('.msg').textContent = message;
        const dismiss = () => { el.classList.add('hide'); setTimeout(() => el.remove(), 250); };
        el.querySelector('.close').addEventListener('click', dismiss);
        toastStack.appendChild(el);
        setTimeout(dismiss, type === 'error' ? 7000 : 4500);
    }
    window.msoToast = toast;

    // Session flash messages rendered by the server.
    try {
        JSON.parse(document.body.dataset.flash || '[]').forEach(f => toast(f.message, f.type));
    } catch (e) { /* ignore malformed flash */ }

    /* ----------------------------------------------------------------------
       Fetch helper
       ---------------------------------------------------------------------- */
    async function api(url, { method = 'GET', body = null } = {}) {
        const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;
        let payload = body;
        if (body && !(body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
            payload = JSON.stringify(body);
        }
        const res = await fetch(url, { method, headers, body: payload, credentials: 'same-origin' });
        let data = {};
        try { data = await res.json(); } catch (e) { /* non-JSON */ }
        if (!res.ok) {
            const err = new Error(data.message || 'Something went wrong. Please try again.');
            err.status = res.status;
            err.data = data;
            throw err;
        }
        return data;
    }

    function setLoading(btn, on) {
        if (!btn) return;
        if (on) {
            btn.dataset.label = btn.innerHTML;
            btn.classList.add('is-loading');
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border me-2" role="status" aria-hidden="true"></span>${btn.dataset.loadingText || 'Please wait…'}`;
        } else {
            btn.classList.remove('is-loading');
            btn.disabled = false;
            if (btn.dataset.label) btn.innerHTML = btn.dataset.label;
        }
    }

    function handleError(err) {
        if (err.status === 419) {
            toast('Your session expired. Refreshing the page…', 'error');
            setTimeout(() => location.reload(), 1200);
            return;
        }
        const first = err.data?.errors ? Object.values(err.data.errors)[0]?.[0] : null;
        toast(first || err.message, 'error');
    }

    /* ----------------------------------------------------------------------
       Cart badge
       ---------------------------------------------------------------------- */
    function updateCartBadge(count) {
        $$('[data-cart-count]').forEach(badge => {
            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.toggle('is-empty', !count);
            badge.classList.remove('bump');
            void badge.offsetWidth; // restart animation
            badge.classList.add('bump');
        });
        $$('[data-cart-count-text]').forEach(el => { el.textContent = `${count} item${count === 1 ? '' : 's'}`; });
    }

    /* ----------------------------------------------------------------------
       Quantity controls
       ---------------------------------------------------------------------- */
    function clampQty(input) {
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '99', 10);
        let v = parseInt(input.value, 10);
        if (Number.isNaN(v)) v = min;
        v = Math.max(min, Math.min(max, v));
        input.value = v;
        return v;
    }

    function syncQtyButtons(wrap) {
        const input = $('input', wrap);
        const v = parseInt(input.value, 10);
        $('[data-qty-minus]', wrap).disabled = v <= parseInt(input.min || '1', 10);
        $('[data-qty-plus]', wrap).disabled = v >= parseInt(input.max || '99', 10);
    }

    $$('[data-qty]').forEach(wrap => {
        const input = $('input', wrap);
        const change = delta => {
            const before = input.value;
            input.value = parseInt(input.value || '0', 10) + delta;
            clampQty(input);
            syncQtyButtons(wrap);
            if (input.value !== before) input.dispatchEvent(new Event('change', { bubbles: true }));
        };
        $('[data-qty-minus]', wrap).addEventListener('click', () => change(-1));
        $('[data-qty-plus]', wrap).addEventListener('click', () => change(1));
        input.addEventListener('blur', () => { clampQty(input); syncQtyButtons(wrap); });
        syncQtyButtons(wrap);
    });

    /* ----------------------------------------------------------------------
       Add to cart (any form with data-cart-add)
       ---------------------------------------------------------------------- */
    document.addEventListener('submit', async e => {
        const form = e.target.closest('form[data-cart-add]');
        if (!form) return;
        e.preventDefault();

        const btn = e.submitter && form.contains(e.submitter) ? e.submitter : $('[type="submit"]', form);
        const buyNow = btn?.dataset.buyNow !== undefined;
        setLoading(btn, true);
        try {
            const data = await api(form.action, { method: 'POST', body: new FormData(form) });
            updateCartBadge(data.cart.count);
            if (buyNow) {
                goToCheckout();
                return;
            }
            toast(data.message, 'success', `<div class="mt-1"><a href="${form.dataset.cartUrl || '/cart'}">View cart</a> · <a href="#" data-checkout>Checkout</a></div>`);
            const inCart = $('[data-in-cart-note]');
            if (inCart && data.qty) {
                inCart.hidden = false;
                $('[data-in-cart-qty]', inCart).textContent = data.qty;
            }
        } catch (err) {
            handleError(err);
        } finally {
            setLoading(btn, false);
        }
    });

    /* ----------------------------------------------------------------------
       Cart page: change quantity / remove line, totals update live
       ---------------------------------------------------------------------- */
    const cartRoot = $('[data-cart-root]');

    function renderCartTotals(cart) {
        if (!cart) return;
        Object.entries(cart.formatted).forEach(([key, value]) => {
            $$(`[data-cart-total="${key}"]`).forEach(el => { el.textContent = value; });
        });
        const free = cart.totals.shipping === 0 && cart.totals.merchandise > 0;
        $$('[data-shipping-label]').forEach(el => { el.textContent = free ? 'Free' : cart.formatted.shipping; el.classList.toggle('text-sage', free); });
        $$('[data-discount-row]').forEach(el => { el.hidden = cart.totals.discount <= 0; });
        const remaining = cart.totals.free_shipping_remaining;
        const pct = Math.min(100, Math.round((cart.totals.merchandise / cart.free_shipping_threshold) * 100));
        $$('[data-ship-progress]').forEach(el => { el.style.width = `${pct}%`; });
        $$('[data-ship-message]').forEach(el => {
            el.innerHTML = remaining > 0
                ? `Add <strong>${cart.formatted.free_shipping_remaining}</strong> more to get <strong>free shipping</strong>.`
                : '<i class="bi bi-check-circle-fill text-sage me-1"></i>You\'ve unlocked <strong>free shipping</strong>!';
        });
        Object.entries(cart.lines || {}).forEach(([bookId, line]) => {
            const row = $(`[data-cart-line="${bookId}"]`);
            if (!row) return;
            $('[data-line-total]', row).textContent = line.line_total;
            const input = $('[data-qty] input', row);
            if (input && parseInt(input.value, 10) !== line.qty) { input.value = line.qty; syncQtyButtons($('[data-qty]', row)); }
        });
        updateCartBadge(cart.count);
        if (cart.count === 0 && cartRoot) setTimeout(() => location.reload(), 350);
    }

    if (cartRoot) {
        const timers = {};
        cartRoot.addEventListener('change', e => {
            const input = e.target.closest('[data-cart-line] [data-qty] input');
            if (!input) return;
            const row = input.closest('[data-cart-line]');
            const id = row.dataset.cartLine;
            clearTimeout(timers[id]);
            timers[id] = setTimeout(async () => {
                row.classList.add('is-busy');
                try {
                    const data = await api(row.dataset.updateUrl, { method: 'PATCH', body: { qty: clampQty(input) } });
                    renderCartTotals(data.cart);
                    if (data.message !== 'Cart updated.') toast(data.message, 'info');
                } catch (err) {
                    handleError(err);
                } finally {
                    row.classList.remove('is-busy');
                }
            }, 350);
        });

        cartRoot.addEventListener('click', async e => {
            const btn = e.target.closest('[data-cart-remove]');
            if (!btn) return;
            e.preventDefault();
            const row = btn.closest('[data-cart-line]');
            row.classList.add('is-busy');
            try {
                const data = await api(row.dataset.updateUrl, { method: 'DELETE' });
                row.classList.add('is-removing');
                setTimeout(() => row.remove(), 300);
                renderCartTotals(data.cart);
                toast(data.message, 'success');
            } catch (err) {
                row.classList.remove('is-busy');
                handleError(err);
            }
        });
    }

    /* ----------------------------------------------------------------------
       Checkout gate: guests must sign in or sign up first (cart is kept)
       ---------------------------------------------------------------------- */
    const authModalEl = $('#authModal');
    const authModal = authModalEl && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(authModalEl) : null;
    const checkoutUrl = document.body.dataset.checkoutUrl;

    function openAuth(tab = 'register', redirectTo = checkoutUrl, reason = null) {
        if (!authModal) { location.href = document.body.dataset.loginUrl; return; }
        switchAuthTab(tab);
        $$('input[name="redirect_to"]', authModalEl).forEach(i => { i.value = redirectTo || ''; });
        $$('[data-auth-reason]', authModalEl).forEach(el => {
            el.textContent = reason || 'Sign in or create a free account to complete your order.';
        });
        authModal.show();
    }
    window.msoOpenAuth = openAuth;

    function goToCheckout() {
        if (isGuest) openAuth('register', checkoutUrl);
        else location.href = checkoutUrl;
    }

    document.addEventListener('click', e => {
        const trigger = e.target.closest('[data-checkout]');
        if (trigger) {
            e.preventDefault();
            goToCheckout();
            return;
        }
        const authTrigger = e.target.closest('[data-open-auth]');
        if (authTrigger && authModal) {
            e.preventDefault();
            openAuth(authTrigger.dataset.openAuth || 'login', authTrigger.dataset.redirect || location.href, authTrigger.dataset.reason || 'Welcome! Sign in to your account or create one in seconds.');
        }
    });

    /* ----------------------------------------------------------------------
       Auth forms (modal and standalone pages)
       ---------------------------------------------------------------------- */
    function switchAuthTab(tab) {
        $$('[data-auth-tab]').forEach(b => {
            const on = b.dataset.authTab === tab;
            b.classList.toggle('active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        $$('[data-auth-panel]').forEach(p => p.classList.toggle('active', p.dataset.authPanel === tab));
        const firstInput = $(`[data-auth-panel="${tab}"] input:not([type="hidden"])`);
        if (firstInput && authModalEl?.classList.contains('show')) setTimeout(() => firstInput.focus(), 50);
    }
    document.addEventListener('click', e => {
        const tabBtn = e.target.closest('[data-auth-tab], [data-auth-switch]');
        if (!tabBtn) return;
        e.preventDefault();
        switchAuthTab(tabBtn.dataset.authTab || tabBtn.dataset.authSwitch);
    });
    authModalEl?.addEventListener('shown.bs.modal', () => $('.auth-panel.active input:not([type="hidden"])', authModalEl)?.focus());

    function clearErrors(form) {
        $$('.is-invalid', form).forEach(el => el.classList.remove('is-invalid'));
        $$('.invalid-feedback[data-for]', form).forEach(el => { el.textContent = ''; });
        const alert = $('[data-form-alert]', form);
        if (alert) { alert.hidden = true; alert.textContent = ''; }
    }

    function showErrors(form, errors) {
        let firstField = null;
        Object.entries(errors).forEach(([field, messages]) => {
            const input = form.querySelector(`[name="${field}"]`);
            const feedback = form.querySelector(`.invalid-feedback[data-for="${field}"]`);
            if (input) { input.classList.add('is-invalid'); firstField ||= input; }
            if (feedback) feedback.textContent = messages[0];
            else {
                const alert = $('[data-form-alert]', form);
                if (alert) { alert.hidden = false; alert.textContent = messages[0]; }
            }
        });
        if (firstField) firstField.focus();
        else $('[data-form-alert]', form)?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    }

    document.addEventListener('submit', async e => {
        const form = e.target.closest('form[data-auth-form]');
        if (!form) return;
        e.preventDefault();
        clearErrors(form);

        // Client-side checks first, so mistakes show instantly.
        const clientErrors = {};
        $$('[required]', form).forEach(input => {
            const empty = input.type === 'checkbox' ? !input.checked : !input.value.trim();
            if (empty) clientErrors[input.name] = [input.dataset.requiredMessage || 'This field is required.'];
            else if (input.type === 'email' && !input.checkValidity()) clientErrors[input.name] = ['Enter a valid email address.'];
        });
        const pw = form.querySelector('[name="password"]');
        const confirm = form.querySelector('[name="password_confirmation"]');
        if (confirm && pw && pw.value && confirm.value && pw.value !== confirm.value) clientErrors.password_confirmation = ['Passwords do not match.'];
        if (form.dataset.authForm === 'register' && pw?.value && (pw.value.length < 8 || !/[A-Za-z]/.test(pw.value) || !/\d/.test(pw.value))) {
            clientErrors.password = ['Use at least 8 characters with letters and numbers.'];
        }
        if (Object.keys(clientErrors).length) { showErrors(form, clientErrors); return; }

        const btn = $('[type="submit"]', form);
        setLoading(btn, true);
        try {
            const data = await api(form.action, { method: 'POST', body: new FormData(form) });
            if (btn) btn.innerHTML = '<i class="bi bi-check2-circle me-2"></i>Success! Redirecting…';
            location.href = data.redirect || '/';
        } catch (err) {
            setLoading(btn, false);
            if (err.status === 422 && err.data?.errors) showErrors(form, err.data.errors);
            else if (err.status === 429) showErrors(form, { _: ['Too many attempts. Please wait a minute and try again.'] });
            else handleError(err);
        }
    });

    // Password visibility toggles
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-password-toggle]');
        if (!btn) return;
        const input = btn.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.innerHTML = `<i class="bi ${show ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
    });

    // Password strength meter
    document.addEventListener('input', e => {
        const input = e.target.closest('[data-strength]');
        if (!input) return;
        const meter = document.getElementById(input.dataset.strength);
        if (!meter) return;
        const v = input.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Za-z]/.test(v) && /\d/.test(v)) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
        const colors = ['#d9cbbd', '#b23a3a', '#c8893b', '#7aa35a', '#2f7a54'];
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        const bar = meter.querySelector('span');
        bar.style.width = `${(score / 4) * 100}%`;
        bar.style.background = colors[score];
        const label = document.getElementById(`${input.dataset.strength}-label`);
        if (label) label.textContent = v ? `Password strength: ${labels[score] || 'Weak'}` : 'Use 8+ characters with letters and numbers.';
    });

    /* ----------------------------------------------------------------------
       Generic client-side validation for forms marked data-validate
       ---------------------------------------------------------------------- */
    document.addEventListener('submit', e => {
        const form = e.target.closest('form[data-validate]');
        if (!form) return;
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopImmediatePropagation();
            form.classList.add('was-validated');
            form.querySelector(':invalid')?.focus();
            return;
        }
        const btn = $('[type="submit"][data-loading-text]', form);
        if (btn && !form.dataset.cartAdd) setLoading(btn, true);
    }, true);

    /* ----------------------------------------------------------------------
       Confirm dialogs: <form data-confirm="Question?">
       ---------------------------------------------------------------------- */
    const confirmEl = $('#confirmModal');
    document.addEventListener('submit', e => {
        const form = e.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed === '1' || !confirmEl) return;
        e.preventDefault();
        $('[data-confirm-title]', confirmEl).textContent = form.dataset.confirmTitle || 'Are you sure?';
        $('[data-confirm-text]', confirmEl).textContent = form.dataset.confirm;
        const ok = $('[data-confirm-ok]', confirmEl);
        ok.textContent = form.dataset.confirmButton || 'Confirm';
        ok.className = `btn ${form.dataset.confirmDanger !== undefined ? 'btn-danger' : 'btn-brand'}`;
        const modal = bootstrap.Modal.getOrCreateInstance(confirmEl);
        ok.onclick = () => {
            form.dataset.confirmed = '1';
            modal.hide();
            form.requestSubmit ? form.requestSubmit() : form.submit();
        };
        modal.show();
    });

    /* ----------------------------------------------------------------------
       Catalog: filters submit on change
       ---------------------------------------------------------------------- */
    $$('form[data-autosubmit]').forEach(form => {
        form.addEventListener('change', e => {
            if (e.target.matches('[data-no-autosubmit]')) return;
            $$('[data-results]').forEach(el => el.classList.add('opacity-50'));
            form.requestSubmit ? form.requestSubmit() : form.submit();
        });
        // Strip empty fields so URLs stay readable.
        form.addEventListener('submit', () => {
            $$('input, select', form).forEach(el => { if (!el.value) el.disabled = true; });
        });
    });

    /* ----------------------------------------------------------------------
       Newsletter
       ---------------------------------------------------------------------- */
    document.addEventListener('submit', async e => {
        const form = e.target.closest('form[data-newsletter]');
        if (!form) return;
        e.preventDefault();
        const input = $('input[type="email"]', form);
        if (!input.checkValidity() || !input.value) {
            toast('Enter a valid email address to subscribe.', 'error');
            input.focus();
            return;
        }
        const btn = $('[type="submit"]', form);
        setLoading(btn, true);
        try {
            const data = await api(form.action, { method: 'POST', body: new FormData(form) });
            toast(data.message, 'success');
            form.reset();
        } catch (err) {
            handleError(err);
        } finally {
            setLoading(btn, false);
        }
    });

    /* ----------------------------------------------------------------------
       Book page: gallery & sticky mobile buy bar
       ---------------------------------------------------------------------- */
    $$('[data-gallery-thumb]').forEach(btn => {
        btn.addEventListener('click', () => {
            const main = $('[data-gallery-main]');
            if (main) main.src = btn.dataset.galleryThumb;
            $$('[data-gallery-thumb]').forEach(b => b.classList.toggle('active', b === btn));
        });
    });

    const buyBox = $('[data-buy-box]');
    const buyBar = $('[data-mobile-buy-bar]');
    if (buyBox && buyBar && 'IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            buyBar.classList.toggle('show', !entry.isIntersecting && entry.boundingClientRect.top < 0);
        }).observe(buyBox);
    }

    /* ----------------------------------------------------------------------
       Checkout: saved addresses, payment reference
       ---------------------------------------------------------------------- */
    const checkoutForm = $('[data-checkout-form]');
    if (checkoutForm) {
        $$('[data-address-pick]', checkoutForm).forEach(radio => {
            radio.addEventListener('change', () => {
                const fill = JSON.parse(radio.dataset.addressPick || '{}');
                Object.entries(fill).forEach(([name, value]) => {
                    const field = checkoutForm.querySelector(`[name="${name}"]`);
                    if (field) field.value = value;
                });
                const save = $('[name="save_address"]', checkoutForm);
                if (save) save.checked = !radio.value;
            });
        });

        const syncPayment = () => {
            const selected = $('input[name="payment_method"]:checked', checkoutForm);
            $$('[data-payment-details]', checkoutForm).forEach(box => {
                const on = selected && box.dataset.paymentDetails === selected.value;
                box.hidden = !on;
                $$('input', box).forEach(i => { i.required = on; i.disabled = !on; });
            });
        };
        $$('input[name="payment_method"]', checkoutForm).forEach(r => r.addEventListener('change', syncPayment));
        syncPayment();
    }

    /* ----------------------------------------------------------------------
       Open the auth modal automatically when the server asks for it
       ---------------------------------------------------------------------- */
    if (document.body.dataset.openAuth && authModal) {
        openAuth(document.body.dataset.openAuth, document.body.dataset.authRedirect || checkoutUrl);
    }
})();
