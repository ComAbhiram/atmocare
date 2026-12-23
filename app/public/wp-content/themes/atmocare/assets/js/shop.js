/* Progressive enhancement only. Every result, count, chip and page comes from WordPress. */
(() => {
  'use strict';
  const shop = document.querySelector('[data-shop]');
  if (!shop) return;
  const find = selector => shop.querySelector(selector);
  const panel = find('[data-shop-filters]');
  const form = find('[data-filter-form]');
  const toggle = find('[data-filter-toggle]');
  const backdrop = find('[data-filter-backdrop]');
  if (!panel || !form || !toggle || !backdrop) return;
  const layout = find('[data-shop-layout]');
  const desktop = window.matchMedia('(min-width: 64.01rem)');
  const label = find('[data-filter-toggle-label]');
  let folded = false;
  let open = false;
  let previousOverflow = '';
  let isolated = [];

  // Inert siblings at each ancestor level keep the drawer modal for keyboard and AT users.
  function isolate(active) {
    if (active && !isolated.length) {
      previousOverflow = document.documentElement.style.overflow;
      document.documentElement.style.overflow = 'hidden';
      let current = panel;
      while (current.parentElement && current !== document.body) {
        [...current.parentElement.children].forEach(sibling => {
          if (sibling !== current && sibling !== backdrop && !sibling.inert && !['SCRIPT', 'STYLE', 'LINK'].includes(sibling.tagName)) {
            sibling.inert = true;
            isolated.push(sibling);
          }
        });
        current = current.parentElement;
      }
    } else if (!active && isolated.length) {
      isolated.forEach(element => { element.inert = false; });
      isolated = [];
      document.documentElement.style.overflow = previousOverflow;
    }
  }

  function render() {
    const modal = !desktop.matches && open;
    isolate(modal);
    layout.classList.toggle('is-filters-hidden', desktop.matches && folded);
    panel.classList.toggle('is-open', modal);
    panel.inert = desktop.matches ? folded : !open;
    backdrop.hidden = !modal;
    toggle.setAttribute('aria-expanded', String(desktop.matches ? !folded : open));
    label.textContent = desktop.matches ? (folded ? 'Show Filters' : 'Hide Filters') : 'Filters';
    if (modal) {
      panel.setAttribute('role', 'dialog');
      panel.setAttribute('aria-modal', 'true');
    } else {
      panel.removeAttribute('role');
      panel.removeAttribute('aria-modal');
    }
  }

  function close() {
    if (!open) return;
    open = false;
    render();
    toggle.focus();
  }

  toggle.addEventListener('click', () => {
    if (desktop.matches) folded = !folded;
    else open = !open;
    render();
    if (open) panel.querySelector('[data-filter-close]').focus();
  });
  panel.querySelector('[data-filter-close]').addEventListener('click', close);
  backdrop.addEventListener('click', close);
  document.addEventListener('keydown', event => {
    if (!open || desktop.matches) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      close();
    }
    if (event.key !== 'Tab') return;
    const focusable = [...panel.querySelectorAll('a[href], button, input, select, summary, [tabindex="0"]')]
      .filter(element => !element.disabled && element.getClientRects().length && getComputedStyle(element).visibility !== 'hidden');
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (!first) {
      event.preventDefault();
      panel.focus();
    } else if (event.shiftKey && (document.activeElement === first || document.activeElement === panel)) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
  desktop.addEventListener('change', () => {
    const hadFocus = panel.contains(document.activeElement);
    open = false;
    render();
    if (hadFocus && panel.inert) toggle.focus();
  });

  const range = find('[data-price-range]');
  const min = form.elements.namedItem('min_price');
  const max = form.elements.namedItem('max_price');
  const currency = window.atmocareData?.currency || 'AED';
  const price = value => `${currency} ${Number(value).toLocaleString('en-US', { maximumFractionDigits: 2 })}`;
  function syncRange(moved) {
    if (Number(min.value) > Number(max.value)) {
      if (moved === min) min.value = max.value;
      else max.value = min.value;
    }
    range.style.setProperty('--lo', `${Number(min.value) / Number(min.max) * 100}%`);
    range.style.setProperty('--hi', `${Number(max.value) / Number(max.max) * 100}%`);
    find('[data-price-min]').textContent = price(min.value);
    find('[data-price-max]').textContent = price(max.value);
    min.setAttribute('aria-valuetext', price(min.value));
    max.setAttribute('aria-valuetext', price(max.value));
  }
  form.addEventListener('input', event => {
    if (event.target.type === 'range') syncRange(event.target);
  });

  // GET remains the fallback. Enhancement uses the contract's comma-separated URLs.
  form.addEventListener('submit', event => {
    event.preventDefault();
    const url = new URL(form.action, window.location.href);
    const values = new FormData(form);
    url.search = '';
    const groups = new Map();
    values.forEach((value, name) => {
      if (name.endsWith('[]')) {
        const key = name.slice(0, -2);
        if (!groups.has(key)) groups.set(key, []);
        groups.get(key).push(value);
      } else if (!(name === 'min_price' && Number(value) === Number(min.min)) && !(name === 'max_price' && Number(value) === Number(max.max))) {
        url.searchParams.set(name, value);
      }
    });
    groups.forEach((value, name) => url.searchParams.set(name, value.join(',')));
    window.location.assign(url.href);
  });
  // Desktop mirrors the approved auto-apply behavior; mobile batches changes until Apply.
  form.addEventListener('change', event => {
    // An attribute can be listed under several categories: keep its copies in step.
    if (event.target.type === 'checkbox') form.querySelectorAll('input[type="checkbox"]').forEach(box => { if (box.name === event.target.name && box.value === event.target.value) box.checked = event.target.checked; });
    if (desktop.matches && ['checkbox', 'range'].includes(event.target.type)) form.requestSubmit();
  });
  find('[data-shop-orderby]')?.addEventListener('change', () => form.requestSubmit());

  const bar = find('[data-shop-bar]');
  const setBarHeight = () => shop.style.setProperty('--shop-bar-h', `${bar.offsetHeight}px`);
  const intro = find('[data-shop-intro]');
  const introText = find('[data-shop-intro-text]');
  const more = find('[data-shop-intro-more]');
  function fitIntro() {
    if (!intro || intro.classList.contains('is-open')) return;
    more.hidden = introText.scrollHeight <= introText.clientHeight + 1;
  }
  if (intro && more) {
    intro.classList.remove('is-open');
    more.setAttribute('aria-expanded', 'false');
    more.addEventListener('click', () => {
      const expanded = intro.classList.toggle('is-open');
      more.textContent = expanded ? 'View Less' : 'View More';
      more.setAttribute('aria-expanded', String(expanded));
    });
    fitIntro();
  }
  if ('ResizeObserver' in window) {
    new ResizeObserver(setBarHeight).observe(bar);
    if (intro) new ResizeObserver(fitIntro).observe(introText);
  } else {
    window.addEventListener('resize', () => { setBarHeight(); fitIntro(); });
  }
  shop.classList.add('shop--enhanced');
  syncRange();
  render();
  setBarHeight();
})();
