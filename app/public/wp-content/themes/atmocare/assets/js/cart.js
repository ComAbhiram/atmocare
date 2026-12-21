/* Cart page. A quantity change posts WooCommerce's cart form in the background and swaps in the cart the server sends back,
   so quantities, line totals, summary and badges always agree. Until then the old amounts are dimmed, the summary says
   "Updating your cart…", and links such as Proceed to Checkout wait for the answer. The Update Cart button stays as the
   no-JavaScript path, and is the fallback when the background request fails. */
(() => {
  let cart = document.querySelector('[data-cart]');
  if (!cart || !cart.querySelector('[data-cart-form]')) return;
  let timer = 0;
  let sending = false;
  let changed = false;  // a quantity differs from what the server last confirmed
  let next = '';        // link clicked while waiting
  const status = text => { const el = cart.querySelector('[data-cart-status]'); if (el) el.textContent = text; };

  const later = () => {
    changed = true;
    cart.setAttribute('aria-busy', 'true');
    status(cart.dataset.updating);
    clearTimeout(timer);
    timer = setTimeout(send, 400);
  };

  async function send() {
    if (sending) return; // the running request sends the newer quantities when it ends
    sending = true;
    changed = false;
    const form = cart.querySelector('[data-cart-form]');
    const data = new FormData(form);
    data.set('update_cart', '1');
    data.set('atmocare_partial', '1');
    try {
      const res = await fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' });
      if (!res.ok) throw new Error(res.status);
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const fresh = doc.querySelector('[data-cart]');
      if (!fresh) throw new Error('no cart');
      sending = false;
      if (changed) { clearTimeout(timer); send(); return; }
      if (next) { window.location.assign(next); return; }
      swap(fresh, doc);
    } catch {
      sending = changed = false;
      form.requestSubmit(form.querySelector('[data-cart-update]')); // full page load: WooCommerce's own path
    }
  }

  function swap(fresh, doc) {
    const active = document.activeElement;
    const input = active?.closest('.cart-item .qty')?.querySelector('.qty__input');
    const step = active?.dataset.step;
    cart.replaceWith(fresh);
    cart = fresh;
    ready();
    if (input) {
      const box = document.getElementById(input.id)?.closest('.qty');
      const target = step && box?.querySelector(`[data-step="${step}"]:not(:disabled)`);
      (target || box?.querySelector('.qty__input'))?.focus({ preventScroll: true });
    }
    ['[data-cart-count]', '[data-cart-link]'].forEach(selector => {
      const sent = doc.querySelectorAll(selector);
      document.querySelectorAll(selector).forEach((el, i) => {
        if (!sent[i]) return;
        if (selector === '[data-cart-count]') { el.textContent = sent[i].textContent; el.hidden = sent[i].hidden; }
        else el.setAttribute('aria-label', sent[i].getAttribute('aria-label'));
      });
    });
    status(cart.dataset.updated);
  }

  function ready() {
    cart.querySelector('[data-cart-update]').classList.add('visually-hidden');
    cart.querySelectorAll('.cart-item .qty').forEach(box => {
      const input = box.querySelector('.qty__input');
      const max = Number(input.max) || 99;
      const limits = () => box.querySelectorAll('[data-step]').forEach(btn => { btn.disabled = input.readOnly || (btn.dataset.step < 0 ? input.value <= 1 : input.value >= max); });
      const change = value => { input.value = Math.min(max, Math.max(1, Math.round(Number(value)) || 1)); limits(); later(); };
      box.querySelectorAll('[data-step]').forEach(btn => btn.addEventListener('click', () => change((Number(input.value) || 1) + Number(btn.dataset.step))));
      input.addEventListener('change', () => change(input.value));
    });
    cart.addEventListener('submit', e => {
      if (!sending && !changed) return;
      e.preventDefault(); // Enter in a quantity field: the background update already covers it
    });
    cart.addEventListener('click', e => {
      const link = e.target.closest('a[href]');
      if (!link || (!sending && !changed)) return;
      e.preventDefault();
      next = link.href;
    });
  }

  ready();
  // Back from checkout: browsers may show the page as it was left, with old amounts.
  window.addEventListener('pageshow', e => { if (e.persisted) window.location.reload(); });
})();
