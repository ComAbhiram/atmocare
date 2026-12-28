/* ATMOCARE theme — vanilla JS. Ported from the approved HTML main.js: search uses the WooCommerce Store API, the cart is WooCommerce's. */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- sticky header state ---------- */
  const header = $('[data-header]');
  let lastY = window.scrollY;
  // hide on scroll down, reveal on scroll up; always shown near the top
  const setHidden = hide => header.classList.toggle('is-hidden', hide);
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 40);
    if (y <= header.offsetHeight) { setHidden(false); lastY = y; return; }
    if (Math.abs(y - lastY) < 8) return; // ignore tiny jitters (trackpads, momentum)
    setHidden(y > lastY);
    lastY = y;
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // expose the live header height so sticky content (product stack) can pin just below it
  const setHeaderOffset = () => document.documentElement.style.setProperty('--header-offset', header.offsetHeight + 'px');
  if ('ResizeObserver' in window) new ResizeObserver(setHeaderOffset).observe(header);
  setHeaderOffset();

  /* ---------- overlay helper (menu + search) ---------- */
  function overlay(el, openBtns, closeSel, onOpen) {
    let lastFocus = null;
    const open = () => {
      lastFocus = document.activeElement;
      el.hidden = false;
      requestAnimationFrame(() => el.classList.add('is-open'));
      openBtns.forEach(b => b.setAttribute('aria-expanded', 'true'));
      document.body.style.overflow = 'hidden';
      onOpen && onOpen();
    };
    const close = () => {
      el.classList.remove('is-open');
      openBtns.forEach(b => b.setAttribute('aria-expanded', 'false'));
      document.body.style.overflow = '';
      setTimeout(() => { el.hidden = true; }, 400);
      lastFocus && lastFocus.focus({ preventScroll: true }); // the opener can sit in the hidden sticky header
    };
    openBtns.forEach(b => b.addEventListener('click', open));
    el.addEventListener('click', e => { if (e.target.closest(closeSel)) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !el.hidden) close(); });
    return { open, close, isOpen: () => !el.hidden };
  }

  const nav = $('[data-mobile-nav]');
  const menu = overlay(nav, $$('[data-menu-open]'), '[data-menu-close]', () => $('a', nav).focus({ preventScroll: true }));
  $$('a', nav).forEach(a => a.addEventListener('click', () => menu.close()));
  window.addEventListener('resize', () => { if (window.innerWidth > 1024 && menu.isOpen()) menu.close(); });

  /* ---------- floating contact buttons: on small screens one button opens the rest ---------- */
  const floats = $('[data-float]');
  if (floats) {
    const toggle = $('[data-float-toggle]', floats);
    const setFloats = open => { floats.classList.toggle('is-open', open); toggle.setAttribute('aria-expanded', String(open)); };
    toggle.addEventListener('click', () => setFloats(!floats.classList.contains('is-open')));
    document.addEventListener('click', e => { if (!floats.contains(e.target)) setFloats(false); });
    floats.addEventListener('keydown', e => { if (e.key === 'Escape') { setFloats(false); toggle.focus(); } });
    // The folded button steps aside while it would cover product text or product buttons (photos are fine).
    let checking = false;
    const checkCover = () => {
      checking = false;
      const r = toggle.getBoundingClientRect(); // empty on large screens, where the buttons stand in the page margin
      const covers = r.width > 0 && [[r.left, r.top], [r.right, r.top], [r.left, r.bottom], [r.right, r.bottom], [r.left + r.width / 2, r.top + r.height / 2]].some(([x, y]) => {
        const under = document.elementsFromPoint(x, y);
        return under.some(el => el.matches('.shop-card__body, .shop-card__actions, .pd')) && !under.some(el => el.matches('.pd-gallery'));
      });
      floats.classList.toggle('is-covering', covers);
    };
    const queueCheck = () => { if (!checking) { checking = true; requestAnimationFrame(checkCover); } };
    ['scroll', 'resize', 'load'].forEach(type => window.addEventListener(type, queueCheck, { passive: true }));
    queueCheck();
  }

  /* ---------- header dropdowns "Shop by Category" and "Services" (disclosure: click/Enter toggles, hover opens on mouse devices, Esc and
     outside click close, focus returns to the button; hovering or focusing a category shows its pane) ---------- */
  $$('[data-mega]').forEach(mega => {
    const btn = $('[data-mega-toggle]', mega);
    const panel = document.getElementById(btn.getAttribute('aria-controls'));
    let timer = 0;
    const setOpen = open => { clearTimeout(timer); btn.setAttribute('aria-expanded', String(open)); panel.hidden = !open; };
    const isOpen = () => btn.getAttribute('aria-expanded') === 'true';
    btn.addEventListener('click', () => setOpen(!isOpen()));
    if (window.matchMedia('(hover: hover)').matches) {
      mega.addEventListener('mouseenter', () => { clearTimeout(timer); timer = setTimeout(() => setOpen(true), 120); });
      mega.addEventListener('mouseleave', () => { clearTimeout(timer); timer = setTimeout(() => setOpen(false), 220); });
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && isOpen()) { const inside = mega.contains(document.activeElement); setOpen(false); if (inside) btn.focus(); } });
    mega.addEventListener('focusout', e => { if (!mega.contains(e.relatedTarget)) setOpen(false); });
    document.addEventListener('click', e => { if (isOpen() && !mega.contains(e.target)) setOpen(false); });
    const cats = $$('[data-mega-cat]', mega);
    const show = i => {
      cats.forEach(c => c.classList.toggle('is-active', c.dataset.megaCat === i));
      $$('[data-mega-pane]', mega).forEach(p => { p.hidden = p.dataset.megaPane !== i; });
    };
    cats.forEach(c => { c.addEventListener('mouseenter', () => show(c.dataset.megaCat)); c.addEventListener('focus', () => show(c.dataset.megaCat)); });
  });
  const mobileGroups = $$('[data-mobile-group]');
  const setGroup = (b, open) => {
    b.setAttribute('aria-expanded', String(open));
    document.getElementById(b.getAttribute('aria-controls')).hidden = !open;
  };
  mobileGroups.forEach(b => b.addEventListener('click', () => {
    const open = b.getAttribute('aria-expanded') !== 'true';
    mobileGroups.forEach(other => setGroup(other, other === b && open)); // One open at a time.
  }));

  /* ---------- cart drawer (approved design): the header / floating cart icon opens a preview of the WooCommerce cart from
     the right. Reads and changes the cart through the Store API; badges refresh through cart fragments. On the cart and
     checkout pages the icon stays a plain link. ---------- */
  const D = window.atmocareData || {};
  const cartLinks = $$('[data-cart-link]');
  if (D.cartApi && !D.onCart && cartLinks.length) {
    const t = D.i18n || {};
    const svg = d => `<svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="${d}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
    const ICON = { close: 'm6 6 12 12M18 6 6 18', minus: 'M6 12h12', plus: 'M12 6v12M6 12h12', arrow: 'M4 12h15m-5-5 5 5-5 5', bag: 'M5 8h14l-1 12H6L5 8ZM9 8V6.5a3 3 0 0 1 6 0V8' };
    const esc = s => String(s).replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    const fill = (tpl, name) => String(tpl || '').replace('%s', name);
    const money = (minor, cur) => {
      const n = Number(minor) / 10 ** (cur.currency_minor_unit ?? 2);
      return (cur.currency_prefix || '') + n.toLocaleString('en-US', { maximumFractionDigits: cur.currency_minor_unit ?? 2 }) + (cur.currency_suffix || '');
    };
    const drawer = document.createElement('div');
    drawer.className = 'cart-drawer';
    drawer.hidden = true;
    drawer.innerHTML = `
      <div class="cart-drawer__backdrop" data-cart-close></div>
      <aside class="cart-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title">
        <div class="cart-drawer__head">
          <h2 class="cart-drawer__title" id="cart-drawer-title">${esc(t.yourCart)} <span data-cd-count></span></h2>
          <button class="icon-btn" type="button" aria-label="${esc(t.close)}" data-cart-close>${svg(ICON.close)}</button>
        </div>
        <ul class="cart-drawer__list" data-cd-list></ul>
        <div class="cart-drawer__empty" data-cd-empty hidden>
          <span class="cart-drawer__empty-icon" aria-hidden="true">${svg(ICON.bag)}</span>
          <p data-cd-empty-text aria-live="polite">${esc(t.empty)}</p>
          <a class="btn btn--primary" href="${esc(D.shopUrl)}">${esc(t.continue)}${svg(ICON.arrow)}</a>
        </div>
        <div class="cart-drawer__foot" data-cd-foot hidden>
          <p class="cart-drawer__sub"><span>${esc(t.subtotal)}</span><strong data-cd-subtotal></strong></p>
          <p class="cart-drawer__note">${esc(t.note)}</p>
          <div class="cart-drawer__actions">
            <a class="btn btn--ghost" href="${esc(D.cartUrl)}">${esc(t.viewCart)}</a>
            <a class="btn btn--primary" href="${esc(D.checkoutUrl)}">${esc(t.checkout)}${svg(ICON.arrow)}</a>
          </div>
        </div>
      </aside>`;
    document.body.appendChild(drawer);
    const list = $('[data-cd-list]', drawer);

    const api = async (path = '', body = null) => {
      const res = await fetch(D.cartApi + path, {
        method: body ? 'POST' : 'GET',
        credentials: 'same-origin',
        headers: Object.assign({ Accept: 'application/json', Nonce: D.storeNonce }, body ? { 'Content-Type': 'application/json' } : {}),
        body: body ? JSON.stringify(body) : null,
      });
      const nonce = res.headers.get('Nonce');
      if (nonce) D.storeNonce = nonce;
      if (!res.ok) throw new Error(res.status);
      return res.json();
    };

    /* The newest cart the server sent is kept for the browser session, so the drawer opens at once on the next page too.
       WooCommerce's cart hash cookie tells whether it is still current. Only what the drawer shows is kept, no addresses. */
    const STORE = 'atmocare-cart';
    const cartHash = () => (document.cookie.match(/(?:^|; )woocommerce_cart_hash=([^;]*)/) || [])[1] || '';
    const recall = () => {
      const hash = cartHash();
      if (!hash) return { items: [], items_count: 0, totals: { total_items: 0 } };
      try {
        const kept = JSON.parse(sessionStorage.getItem(STORE));
        return kept && kept.hash === hash ? kept.cart : null;
      } catch { return null; }
    };
    let last = recall();
    const render = cart => {
      last = { items: cart.items || [], items_count: cart.items_count, totals: cart.totals };
      try { sessionStorage.setItem(STORE, JSON.stringify({ hash: cartHash(), cart: last })); } catch { /* storage blocked or full: the drawer just loads as before */ }
      $('.cart-drawer__empty .btn', drawer).hidden = false;
      $('[data-cd-empty-text]', drawer).textContent = t.empty;
      const items = cart.items || [];
      $('[data-cd-count]', drawer).textContent = cart.items_count ? `(${cart.items_count})` : '';
      $('[data-cd-empty]', drawer).hidden = items.length > 0;
      $('[data-cd-foot]', drawer).hidden = items.length === 0;
      list.hidden = items.length === 0;
      $('[data-cd-subtotal]', drawer).textContent = money(cart.totals.total_items, cart.totals);
      list.innerHTML = items.map(i => {
        const img = i.images && i.images[0];
        const type = (i.variation || []).map(v => v.value).join(' · ');
        const max = i.quantity_limits ? i.quantity_limits.maximum : 99;
        return `
        <li class="cart-drawer__item">
          <a class="cart-drawer__media" href="${esc(i.permalink)}" tabindex="-1" aria-hidden="true">${img ? `<img src="${esc(img.thumbnail)}" alt="">` : ''}</a>
          <div class="cart-drawer__info">
            <a class="cart-drawer__name" href="${esc(i.permalink)}">${esc(i.name)}</a>
            ${type ? `<span class="cart-drawer__type">${esc(type)}</span>` : ''}
            <div class="cart-drawer__row">
              <div class="qty qty--sm">
                <button class="qty__btn" type="button" aria-label="${esc(fill(t.decrease, i.name))}" data-cd-dec="${esc(i.key)}" data-qty="${i.quantity}"${i.quantity <= 1 ? ' disabled' : ''}>${svg(ICON.minus)}</button>
                <span class="qty__value" aria-live="polite">${i.quantity}</span>
                <button class="qty__btn" type="button" aria-label="${esc(fill(t.increase, i.name))}" data-cd-inc="${esc(i.key)}" data-qty="${i.quantity}"${i.quantity >= max ? ' disabled' : ''}>${svg(ICON.plus)}</button>
              </div>
              <span class="cart-drawer__price">${money(i.totals.line_total, i.totals)}</span>
            </div>
          </div>
          <button class="cart-drawer__remove" type="button" aria-label="${esc(fill(t.remove, i.name))}" data-cd-remove="${esc(i.key)}">${svg(ICON.close)}</button>
        </li>`;
      }).join('');
    };
    const showError = () => {
      list.hidden = true;
      $('[data-cd-foot]', drawer).hidden = true;
      $('[data-cd-empty]', drawer).hidden = false;
      $('[data-cd-empty-text]', drawer).textContent = t.loadError;
    };
    let loading = null;
    let version = 0; // goes up with every change, so an answer requested before the change is not shown after it
    const load = () => {
      if (loading) return loading;
      const asked = version;
      const request = api().then(cart => { if (asked === version) render(cart); }).catch(() => { if (asked === version) showError(); }).finally(() => { if (loading === request) loading = null; });
      loading = request;
      return request;
    };
    const waiting = () => { // first opening, before any answer
      list.hidden = true;
      $('[data-cd-foot]', drawer).hidden = true;
      $('[data-cd-empty]', drawer).hidden = false;
      $('.cart-drawer__empty .btn', drawer).hidden = true;
      $('[data-cd-empty-text]', drawer).textContent = t.loading;
    };
    let badgeTimer = 0;
    const refreshBadges = count => {
      $$('[data-cart-count]').forEach(badge => { badge.textContent = count; badge.hidden = !count; });
      clearTimeout(badgeTimer); // WooCommerce's own fragments follow once, after the last change
      badgeTimer = setTimeout(() => window.jQuery && window.jQuery(document.body).trigger('wc_fragment_refresh'), 1200);
    };

    /* A change shows at once and is sent in the background: quick taps on + become one request with the final quantity.
       The server's answer (prices, limits) replaces the preview; a failed request reloads the real cart. */
    const queue = new Map(); // item key => wanted quantity (0 removes)
    let sending = false;
    let sendTimer = 0;
    let next = ''; // link clicked while a change is still being sent
    const flush = async () => {
      if (sending || !queue.size) return;
      sending = true;
      list.setAttribute('aria-busy', 'true');
      const [key, quantity] = queue.entries().next().value;
      try {
        const cart = await api(quantity ? '/update-item' : '/remove-item', quantity ? { key, quantity } : { key });
        if (queue.get(key) === quantity) queue.delete(key);
        if (!queue.size) { keepFocus(() => render(cart)); refreshBadges(cart.items_count); }
      } catch {
        queue.clear();
        load();
      } finally {
        sending = false;
        if (queue.size) flush();
        else { list.removeAttribute('aria-busy'); if (next) window.location.assign(next); }
      }
    };
    const keepFocus = change => {
      const from = document.activeElement?.closest?.('[data-cd-dec], [data-cd-inc]');
      const which = from && ('cdInc' in from.dataset ? 'inc' : 'dec');
      const key = from && (from.dataset.cdInc || from.dataset.cdDec);
      change();
      if (!from) return;
      const again = list.querySelector(`[data-cd-${which}="${CSS.escape(key)}"]`);
      (again && !again.disabled ? again : $('button[data-cart-close]', drawer)).focus();
    };

    list.addEventListener('click', e => {
      const b = e.target.closest('[data-cd-dec], [data-cd-inc], [data-cd-remove]');
      if (!b) return;
      version++;
      loading = null;
      const row = b.closest('.cart-drawer__item');
      const key = b.dataset.cdDec || b.dataset.cdInc || b.dataset.cdRemove;
      if ('cdRemove' in b.dataset) {
        queue.set(key, 0);
        row.remove();
        $('button[data-cart-close]', drawer).focus();
      } else {
        const item = last && last.items.find(i => i.key === key);
        const max = item?.quantity_limits?.maximum ?? 99;
        const quantity = Math.min(max, Math.max(1, (queue.get(key) ?? Number(b.dataset.qty)) + ('cdInc' in b.dataset ? 1 : -1)));
        queue.set(key, quantity);
        $('.qty__value', row).textContent = quantity;
        $('[data-cd-dec]', row).disabled = quantity <= 1;
        $('[data-cd-inc]', row).disabled = quantity >= max;
      }
      clearTimeout(sendTimer);
      sendTimer = setTimeout(flush, 'cdRemove' in b.dataset ? 0 : 300);
    });

    drawer.addEventListener('click', e => {
      const link = e.target.closest('a[href]');
      if (!link || (!queue.size && !sending)) return;
      e.preventDefault();
      next = link.href;
      clearTimeout(sendTimer);
      flush();
    });

    const cartDrawer = overlay(drawer, [], '[data-cart-close]', () => { if (!queue.size) { if (last) render(last); else waiting(); } load(); $('button[data-cart-close]', drawer).focus(); });
    cartLinks.forEach(a => {
      a.setAttribute('aria-haspopup', 'dialog');
      a.addEventListener('click', e => { e.preventDefault(); cartDrawer.open(); });
    });
    if (window.jQuery) window.jQuery(document.body).on('added_to_cart removed_from_cart', () => { version++; last = null; loading = null; load(); });
    // Nothing current kept: fetch it once the page has finished loading, ready for the first opening.
    if (!last) window.addEventListener('load', () => setTimeout(() => { if (!last) load(); }, 300), { once: true });
  }


  /* ---------- search: live product results from the theme's search route (inc/woocommerce.php); the form itself is a real product search ---------- */
  const results = $('[data-search-results]');
  const label = $('[data-search-label]');
  const input = $('[data-search-input]');
  const cfg = window.atmocareData || {};
  const popularLabel = label ? label.textContent : '';
  const esc = s => String(s).replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
  let searchTimer, searchAbort;
  const render = async q => {
    if (!results || !cfg.searchEndpoint) return;
    const term = q.trim();
    clearTimeout(searchTimer);
    searchTimer = setTimeout(async () => {
      searchAbort && searchAbort.abort();
      searchAbort = new AbortController();
      const url = new URL(cfg.searchEndpoint);
      url.searchParams.set('q', term);
      try {
        const res = await fetch(url, { signal: searchAbort.signal, credentials: 'same-origin' });
        const list = res.ok ? await res.json() : [];
        label.textContent = !term ? popularLabel : list.length ? `${list.length} result${list.length === 1 ? '' : 's'}` : 'No results';
        results.innerHTML = list.map(p => {
          const img = p.image ? `<img src="${esc(p.image)}" alt="" width="56" height="56" loading="lazy">` : '';
          return `<li><a href="${esc(p.permalink)}"><span class="search-panel__thumb">${img}</span><span>${esc(p.name)}</span></a></li>`;
        }).join('') || `<li class="search-panel__empty">${esc(`No products found for “${term}”. Try “diffuser” or “oil”.`)}</li>`;
      } catch (err) { if (err.name !== 'AbortError') results.innerHTML = ''; }
    }, term ? 200 : 0);
  };
  const searchPanel = $('[data-search-panel]');
  if (searchPanel && input) {
    overlay(searchPanel, $$('[data-search-open]'), '[data-search-close]', () => { render(input.value); input.focus(); });
    input.addEventListener('input', () => render(input.value));
  }

  /* ---------- toast ---------- */
  const toastEl = $('[data-toast]');
  let toastTimer;
  const toast = msg => {
    toastEl.textContent = msg;
    toastEl.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2600);
  };

  window.atmocareToast = toast;

  /* ---------- cart count: WooCommerce cart fragments replace [data-cart-count]; keep the link labels in step ---------- */
  const paintCartLabels = () => {
    const badge = $('[data-cart-count]');
    const n = badge ? parseInt(badge.textContent, 10) || 0 : 0;
    $$('[data-cart-link]').forEach(l => l.setAttribute('aria-label', `Cart, ${n} item${n === 1 ? '' : 's'}`));
  };
  document.body.addEventListener('wc_fragments_refreshed', paintCartLabels);
  document.body.addEventListener('wc_fragments_loaded', paintCartLabels);
  if (window.jQuery) window.jQuery(document.body).on('wc_fragments_refreshed wc_fragments_loaded added_to_cart removed_from_cart', paintCartLabels);

  /* ---------- product cards on phones: the Add to Cart | View bar sits under the card's details, always shown
     (on larger screens it goes back inside the photo panel and rises on hover) ---------- */
  const phone = window.matchMedia('(max-width: 48rem)');
  const placeCardBars = () => {
    $$('.shop-card').forEach(card => {
      const bar = $('.shop-card__actions', card);
      const media = $('.shop-card__media', card);
      const body = $('.shop-card__body', card);
      if (!bar || !media || !body) return;
      if (phone.matches && bar.parentElement === media) body.after(bar);
      else if (!phone.matches && bar.parentElement === card) media.appendChild(bar);
    });
  };
  placeCardBars();
  phone.addEventListener('change', placeCardBars);

  /* ---------- footer on phones: Quick Links and Products fold into accordions (CSS hides the lists until opened) ---------- */
  $$('.site-footer nav.footer-col').forEach(col => {
    const title = $('.footer-col__title', col);
    const list = $('ul', col);
    if (!title || !list) return;
    col.classList.add('footer-col--acc');
    list.id = list.id || `${title.id || 'footer-col'}-list`;
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'footer-col__toggle';
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-controls', list.id);
    btn.innerHTML = `<span>${title.textContent}</span><span class="footer-col__sign" aria-hidden="true"></span>`;
    title.textContent = '';
    title.appendChild(btn);
    btn.addEventListener('click', () => {
      const open = !col.classList.contains('is-open');
      $$('.site-footer .footer-col--acc').forEach(other => { // One open at a time.
        const on = other === col && open;
        other.classList.toggle('is-open', on);
        $('.footer-col__toggle', other).setAttribute('aria-expanded', String(on));
      });
    });
  });


  /* ---------- generic autoplay helper ---------- */
  function autoplay(root, step, delay) {
    let timer = null;
    const start = () => { if (reduceMotion) return; stop(); timer = setInterval(step, delay); };
    const stop = () => { clearInterval(timer); timer = null; };
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    return { start, stop };
  }

  /* ---------- Swiper as the slide controller (approved decision: sliders run on Swiper with the HTML's look).
     Swiper owns the index, dragging/swiping and slide semantics; virtualTranslate leaves the approved visual
     (fade, coverflow stack) to the existing CSS/JS, which reads the index on slideChange. Swiper is a deferred
     footer script printed after main.js, so wait for DOMContentLoaded. ---------- */
  const withSwiper = fn => (window.Swiper ? fn() : document.addEventListener('DOMContentLoaded', () => window.Swiper && fn()));
  const slideController = (container, opts) => new window.Swiper(container, Object.assign({
    slidesPerView: 'auto', centeredSlides: true, virtualTranslate: true, rewind: true, speed: 0, threshold: 8, a11y: { enabled: false },
  }, opts));

  /* ---------- star ratings: stars fill from a real data-rating; outline stars + invitation until then ---------- */
  $$('.rating').forEach(el => {
    const r = parseFloat(el.dataset.rating);
    const n = parseInt(el.dataset.count, 10);
    if (!(r >= 0 && r <= 5)) { el.setAttribute('aria-label', 'Not yet reviewed'); return; }
    el.style.setProperty('--rating', r);
    $('.rating__label', el).textContent = r.toFixed(1) + (n ? ` (${n})` : '');
    el.setAttribute('aria-label', `Rated ${r.toFixed(1)} out of 5` + (n ? `, ${n} reviews` : ''));
  });

  /* ---------- hero pointer parallax (mouse only) ---------- */
  const hero = $('.hero');
  if (hero && !reduceMotion && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', e => {
      const r = hero.getBoundingClientRect();
      hero.style.setProperty('--mx', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
      hero.style.setProperty('--my', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
    });
    hero.addEventListener('pointerleave', () => { hero.style.setProperty('--mx', 0); hero.style.setProperty('--my', 0); });
  }

  /* ---------- hero carousel: only activates when more than one .hero__banner is present ---------- */
  const banners = $$('.hero__banner');
  const heroTexts = $$('.hero__contents > .hero__content'); // one per slide; empty when all slides share the same words
  if (hero && banners.length > 1) withSwiper(() => {
    const DUR = 6000;
    const pad = n => String(n).padStart(2, '0');
    hero.classList.add('is-carousel');
    hero.style.setProperty('--hero-dur', DUR + 'ms');

    // pager: pill dots (active one fills over DUR) · "up next" card with thumbnail, label and countdown ring
    const labelOf = n => banners[n].dataset.label || `Slide ${n + 1}`;
    const pager = document.createElement('div');
    pager.className = 'container hero-pager';
    pager.innerHTML = `
      <div class="hero-pager__dots" role="group" aria-label="Choose slide"></div>
      <button class="hero-pager__next" type="button">
        <span class="hero-pager__thumb" aria-hidden="true"><img alt=""></span>
        <span class="hero-pager__meta" aria-hidden="true"><small>Up next</small><strong></strong></span>
        <span class="hero-pager__ring" aria-hidden="true">
          <svg class="ring" viewBox="0 0 48 48"><circle class="ring__track" cx="24" cy="24" r="22"/><circle class="ring__prog" cx="24" cy="24" r="22"/></svg>
          <svg class="icon icon--sm"><use href="#i-arrow"/></svg>
        </span>
      </button>`;
    const dotsEl = $('.hero-pager__dots', pager);
    const nextBtn = $('.hero-pager__next', pager);
    const thumb = $('.hero-pager__thumb img', pager);
    const meta = $('.hero-pager__meta', pager);
    const dots = banners.map((_, n) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'hero-pager__dot';
      b.setAttribute('aria-label', `Slide ${n + 1} of ${banners.length}: ${labelOf(n)}`);
      b.innerHTML = '<span></span>';
      dotsEl.append(b);
      return b;
    });
    hero.append(pager);

    // timer that can pause mid-slide and resume with the remaining time, in step with the CSS fill
    let cur = 0, timer = null, startedAt = 0, remaining = DUR, paused = false;
    const schedule = ms => {
      clearTimeout(timer);
      if (reduceMotion) return;
      startedAt = performance.now();
      remaining = ms;
      timer = setTimeout(() => go(cur + 1), ms);
    };
    const swiper = slideController(hero, { wrapperClass: 'hero__media', slideClass: 'hero__slide', simulateTouch: false });
    const go = n => swiper.slideTo((n + banners.length) % banners.length);
    const show = () => {
      cur = swiper.activeIndex;
      const nx = (cur + 1) % banners.length;
      banners.forEach((b, k) => b.classList.toggle('is-active', k === cur));
      heroTexts.forEach((t, k) => { t.classList.toggle('is-active', k === cur); t.inert = k !== cur; });
      dots.forEach(d => d.removeAttribute('aria-current'));
      hero.classList.remove('is-running');
      void hero.offsetWidth; // restart the dot fill + ring countdown
      dots[cur].setAttribute('aria-current', 'true');
      hero.classList.add('is-running');
      thumb.src = banners[nx].currentSrc || banners[nx].src;
      const name = document.createElement('strong'); // a new element replays its entrance; text only, never HTML
      name.textContent = labelOf(nx);
      meta.querySelector('strong').replaceWith(name);
      nextBtn.setAttribute('aria-label', `Up next: ${labelOf(nx)}`);
      if (!paused) schedule(DUR); else remaining = DUR;
    };
    const pause = () => {
      if (paused) return;
      paused = true;
      hero.classList.add('is-paused');
      clearTimeout(timer);
      remaining = Math.max(remaining - (performance.now() - startedAt), 0);
    };
    const resume = () => {
      if (!paused) return;
      paused = false;
      hero.classList.remove('is-paused');
      schedule(remaining);
    };
    hero.addEventListener('mouseenter', pause);
    hero.addEventListener('mouseleave', resume);
    hero.addEventListener('focusin', pause);
    hero.addEventListener('focusout', e => { if (!hero.contains(e.relatedTarget)) resume(); });
    document.addEventListener('visibilitychange', () => (document.hidden ? pause() : resume()));
    dots.forEach((d, n) => d.addEventListener('click', () => go(n)));
    nextBtn.addEventListener('click', () => go(cur + 1));
    swiper.on('slideChange', show);
    show();
  });

  /* ---------- testimonials reel: endless slow drift, pauses on hover/focus/off-screen; arrows step one tile ---------- */
  const reel = $('[data-testi]');
  if (reel) {
    const track = $('[data-testi-track]', reel);
    const originals = [...track.children];
    // cloned sets so the drift can wrap seamlessly: enough of them to fill a wide screen past the wrap point
    const setW = track.scrollWidth || 1;
    for (let sets = Math.max(1, Math.ceil(Math.max(window.screen.width, track.clientWidth) / setW)); sets > 0; sets--) originals.forEach(n => {
      const c = n.cloneNode(true);
      c.setAttribute('aria-hidden', 'true');
      c.querySelectorAll('button').forEach(b => b.tabIndex = -1);
      track.appendChild(c);
    });
    const loopW = () => track.children[originals.length].offsetLeft - track.children[0].offsetLeft;
    const step = () => track.children[1].offsetLeft - track.children[0].offsetLeft;
    const SPEED = 1; // px per frame at 60fps
    let pos = 0, glide = 0, hover = false, inView = false, held = 0, last = 0;
    const wrap = () => { const w = loopW(); if (pos >= w) pos -= w; else if (pos < 0) pos += w; };
    const tick = t => {
      const dt = last ? Math.min(t - last, 50) : 16; last = t;
      if (glide) { // An arrow was pressed: ease towards the next tile, in either direction, across the wrap point.
        const d = Math.abs(glide) < 1 ? glide : glide * (1 - Math.exp(-dt / 110));
        glide -= d; pos += d; wrap();
        track.scrollLeft = pos;
      } else if (!reduceMotion && inView && !hover && t > held) {
        pos += SPEED * dt / 16.67; wrap();
        track.scrollLeft = pos;
      }
      requestAnimationFrame(tick);
    };
    // manual scrolling (swipe, wheel, arrow keys) takes over; the drift resumes from wherever it is left
    track.addEventListener('scroll', () => { if (Math.abs(track.scrollLeft - pos) > 2) { pos = track.scrollLeft; wrap(); if (pos !== track.scrollLeft) track.scrollLeft = pos; } }, { passive: true });
    track.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') hover = true; });
    track.addEventListener('pointerleave', () => { hover = false; });
    track.addEventListener('wheel', () => { glide = 0; }, { passive: true });
    track.addEventListener('pointerdown', () => { glide = 0; held = performance.now() + 2500; });
    reel.addEventListener('focusin', e => { if (e.target.matches(':focus-visible')) hover = true; });
    reel.addEventListener('focusout', () => { hover = false; });
    const by = dir => {
      held = performance.now() + 900;
      if (reduceMotion) { pos += dir * step(); wrap(); track.scrollLeft = pos; } else glide += dir * step();
    };
    $('[data-testi-prev]', reel).addEventListener('click', () => by(-1));
    $('[data-testi-next]', reel).addEventListener('click', () => by(1));

    // each muted clip loads and plays only while it is itself on screen
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => {
        inView = e.isIntersecting;
      }, { threshold: .15 }).observe(reel);
      const clips = new IntersectionObserver(entries => entries.forEach(({ target, isIntersecting }) => {
        if (isIntersecting && !reduceMotion) target.play().catch(() => {}); else target.pause();
      }), { threshold: .15 });
      $$('video', track).forEach(v => clips.observe(v));
    } else inView = true;
    requestAnimationFrame(tick);

    // expand: open the clip in a dialog with sound and controls (the clients page reel has quotes only, no player)
    const player = $('[data-testi-player]', reel.parentElement);
    if (player) {
      const pv = $('video', player);
      track.addEventListener('click', e => {
        const b = e.target.closest('[data-testi-video]');
        if (!b || !player.showModal) return;
        pv.src = b.dataset.testiVideo; pv.muted = false;
        player.showModal(); pv.play().catch(() => {});
      });
      $('[data-testi-close]', player).addEventListener('click', () => player.close());
      player.addEventListener('click', e => { if (e.target === player) player.close(); });
      player.addEventListener('close', () => { pv.pause(); pv.removeAttribute('src'); pv.load(); });
    }
  }

  /* ---------- muted background clips (home and about): load and play only while on screen ---------- */
  if ('IntersectionObserver' in window && !reduceMotion) {
    const seen = new IntersectionObserver(entries => entries.forEach(({ target, isIntersecting }) => {
      if (isIntersecting) target.play().catch(() => {}); else target.pause();
    }), { threshold: .15 });
    $$('[data-play-visible]').forEach(v => seen.observe(v));
  }

  /* ---------- clip expand (about page): the muted preview opens large in a dialog with sound and controls ---------- */
  const clipPlayer = $('[data-clip-player]');
  if (clipPlayer && clipPlayer.showModal) {
    const cv = $('video', clipPlayer);
    $$('[data-clip-video]').forEach(b => b.addEventListener('click', () => {
      cv.src = b.dataset.clipVideo; cv.muted = false;
      clipPlayer.showModal(); cv.play().catch(() => {});
    }));
    $('[data-clip-close]', clipPlayer).addEventListener('click', () => clipPlayer.close());
    clipPlayer.addEventListener('click', e => { if (e.target === clipPlayer) clipPlayer.close(); });
    clipPlayer.addEventListener('close', () => { cv.pause(); cv.removeAttribute('src'); cv.load(); });
  }

  /* ---------- clients coverflow ---------- */
  const cf = $('[data-coverflow]');
  if (cf) withSwiper(() => {
    const items = $$('.coverflow__item', cf);
    let cur = 0;
    const layout = () => {
      const w = items[0].offsetWidth;
      // neighbours shown each side; wide screens get a third, faintest pair to fill the row
      const visible = window.innerWidth < 640 ? 1 : window.innerWidth < 1100 ? 2 : 3;
      items.forEach((item, n) => {
        let off = n - cur;
        const half = items.length / 2;
        if (off > half) off -= items.length;
        if (off < -half) off += items.length;
        const abs = Math.abs(off);
        const hidden = abs > visible;
        // park hidden cards just past the visible stack so they never sweep across the row
        const pos = Math.max(-(visible + 1), Math.min(visible + 1, off));
        const x = pos * w * (window.innerWidth < 640 ? 0.78 : visible === 3 ? 0.8 : 0.72);
        const scale = [1, 0.84, 0.7, 0.58][Math.min(abs, 3)];
        item.style.transform = `translate(-50%, -50%) translateX(${x}px) scale(${scale})`;
        item.style.opacity = hidden ? 0 : [1, 0.7, 0.35, 0.15][abs];
        item.style.zIndex = 20 - abs;
        item.style.filter = abs === 0 ? 'none' : 'grayscale(1)';
        item.style.pointerEvents = hidden ? 'none' : '';
        item.setAttribute('aria-hidden', String(abs !== 0));
      });
    };
    const swiper = slideController(cf, { wrapperClass: 'coverflow__track', slideClass: 'coverflow__item' });
    const go = n => swiper.slideTo((n + items.length) % items.length);
    swiper.on('slideChange', () => { cur = swiper.activeIndex; layout(); });
    const play = autoplay(cf, () => go(cur + 1), 3000);
    $('[data-coverflow-prev]', cf).addEventListener('click', () => { go(cur - 1); play.start(); });
    $('[data-coverflow-next]', cf).addEventListener('click', () => { go(cur + 1); play.start(); });
    items.forEach((item, n) => item.addEventListener('click', () => { go(n); play.start(); }));
    cf.addEventListener('keydown', e => {
      if (e.key === 'ArrowLeft') go(cur - 1);
      if (e.key === 'ArrowRight') go(cur + 1);
    });
    swiper.on('touchEnd', () => play.start());
    window.addEventListener('resize', layout);
    layout();
    play.start();
  });

  /* ---------- in-place film: poster + play button; plays with sound and controls, back to the poster when it ends ---------- */
  $$('[data-film]').forEach(film => {
    const v = $('video', film), btn = $('[data-film-play]', film);
    btn.addEventListener('click', () => {
      film.classList.add('is-playing');
      v.controls = true; v.muted = false;
      v.play().catch(() => {});
      v.focus();
    });
    v.addEventListener('ended', () => {
      film.classList.remove('is-playing');
      v.controls = false; v.load();
      btn.focus();
    });
  });

  /* ---------- count-up figures ---------- */
  // [data-countup] holds the final number (also the element's text, so it reads right without JS); [data-pad] zero-pads it ("03").
  // .is-pending until it starts, .is-counted when it lands (CSS hangs the pop on that); siblings in one list start 180ms apart.
  const counters = $$('[data-countup]');
  if (counters.length && !reduceMotion && 'IntersectionObserver' in window) {
    const fmt = (el, n) => String(n).padStart(+el.dataset.pad || 0, '0');
    counters.forEach(el => { el.textContent = fmt(el, 0); el.classList.add('is-pending'); });
    const countIO = new IntersectionObserver(entries => entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target, end = +el.dataset.countup, dur = 1400;
      const group = el.closest('dl, ul, ol');
      const delay = group ? $$('[data-countup]', group).indexOf(el) * 180 : 0;
      countIO.unobserve(el);
      setTimeout(() => {
        let start;
        el.classList.remove('is-pending');
        el.classList.add('is-counting');
        const tick = now => {
          start ??= now; // time from the first frame's own clock, so progress never goes negative
          const t = Math.min((now - start) / dur, 1);
          el.textContent = fmt(el, Math.round(end * (1 - Math.pow(1 - t, 3))));
          if (t < 1) return requestAnimationFrame(tick);
          el.classList.replace('is-counting', 'is-counted');
        };
        requestAnimationFrame(tick);
      }, delay);
    }), { threshold: 0.6 });
    counters.forEach(el => countIO.observe(el));
  }

  /* ---------- scroll reveal ---------- */
  const reveals = $$('.reveal');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach(el => el.classList.add('is-visible'));
  } else {
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        // small stagger for siblings in the same grid
        const sibs = [...el.parentElement.children].filter(c => c.classList.contains('reveal'));
        el.style.transitionDelay = Math.min(sibs.indexOf(el), 5) * 80 + 'ms';
        el.classList.add('is-visible');
        io.unobserve(el);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach(el => io.observe(el));
  }
})();

/* ---------- My Account: ask before cancelling an order or deleting an address ---------- */
document.addEventListener('click', e => {
  const b = e.target.closest('.order-actions-button.cancel, .account__link[value="delete"]');
  const t = (window.atmocareData || {}).i18n || {};
  if (b && !window.confirm(b.matches('.cancel') ? t.cancelOrder : t.deleteAddress)) e.preventDefault();
});
