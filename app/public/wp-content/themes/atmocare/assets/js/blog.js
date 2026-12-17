/* Blog "Load More": fetches the next listing page and appends its cards; without JS the button is a normal link to that page. */
(() => {
  const more = document.querySelector('[data-blog-more]');
  const list = document.querySelector('[data-blog-list]');
  if (!more || !list) return;
  more.addEventListener('click', async e => {
    e.preventDefault();
    more.setAttribute('aria-busy', 'true');
    try {
      const res = await fetch(more.href, { credentials: 'same-origin' });
      if (!res.ok) throw new Error(res.status);
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const cards = [...doc.querySelectorAll('[data-blog-list] > .story')];
      cards.forEach(card => { card.classList.add('is-visible'); list.append(card); });
      cards[0]?.querySelector('a')?.focus();
      const status = document.querySelector('[data-blog-status]'), newStatus = doc.querySelector('[data-blog-status]');
      if (status && newStatus) status.textContent = newStatus.textContent;
      const next = doc.querySelector('[data-blog-more]');
      if (next) { more.href = next.href; more.removeAttribute('aria-busy'); } else { more.closest('.section-cta')?.remove(); }
    } catch (err) {
      window.location.href = more.href; // fall back to the plain page
    }
  });
})();
