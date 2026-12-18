/* Card rails: static grid while the cards fit, Swiper only when they exceed the measured capacity
   (Document 07, Section 21.6 reference implementation, adapted to the vendored swiper-bundle global).
   Markup contract (template-parts/components/card-rail.php):
     .card-rail[data-carousel="static"] (style="--card-min:…; --card-gap:…" optional, else CSS)
       .swiper > .swiper-wrapper > .swiper-slide (one per card)
       .card-rail__controls[hidden] > button[data-prev], button[data-next]
   Per-rail options: data-rail-options='{"loop":false}' (merged into the Swiper options). */
(() => {
  if (typeof window.Swiper !== 'function') return;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

  const toPx = value => {
    const v = String(value || '').trim();
    const rem = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
    return v.endsWith('rem') ? parseFloat(v) * rem : parseFloat(v) || 0;
  };

  function evaluateRail(rail) {
    const track = rail.querySelector('.swiper');
    const controls = rail.querySelector('.card-rail__controls');
    if (!track) return;
    const css = getComputedStyle(rail);
    const min = toPx(css.getPropertyValue('--card-min')) || 256;
    const gap = toPx(css.getPropertyValue('--card-gap'));
    const capacity = Math.max(1, Math.floor((track.clientWidth + gap) / (min + gap)));
    const count = track.querySelectorAll('.swiper-slide').length;
    const needsCarousel = count > capacity;
    const swiper = track.swiper;

    if (needsCarousel && !swiper) {
      let extra = {};
      try { extra = JSON.parse(rail.dataset.railOptions || '{}'); } catch (e) { extra = {}; }
      rail.dataset.carousel = 'active';
      if (controls) controls.hidden = false;
      new window.Swiper(track, Object.assign({
        slidesPerView: capacity,
        spaceBetween: gap,
        watchOverflow: true,
        grabCursor: true,
        keyboard: { enabled: true, onlyInViewport: true },
        mousewheel: { forceToAxis: true, releaseOnEdges: true, thresholdDelta: 10 },
        navigation: controls ? { prevEl: controls.querySelector('[data-prev]'), nextEl: controls.querySelector('[data-next]') } : false,
        a11y: { enabled: true, slideRole: 'listitem' }, // slides are <li> in a <ul>
        speed: reduce.matches ? 0 : 400,
        on: {
          lock: () => { if (controls) controls.hidden = true; },
          unlock: () => { if (controls) controls.hidden = false; },
        },
      }, extra));
    } else if (needsCarousel && swiper && (swiper.params.slidesPerView !== capacity || swiper.params.spaceBetween !== gap)) {
      swiper.params.slidesPerView = capacity;
      swiper.params.spaceBetween = gap;
      swiper.update();
    } else if (!needsCarousel && swiper) {
      swiper.destroy(true, true);
      rail.dataset.carousel = 'static';
      if (controls) controls.hidden = true;
    }
  }

  function initCardRails(scope = document) {
    const rails = scope.querySelectorAll('.card-rail');
    if (!rails.length) return;
    const pending = new Set();
    let frame = 0;
    const observer = new ResizeObserver(entries => {
      entries.forEach(entry => pending.add(entry.target));
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(() => { pending.forEach(evaluateRail); pending.clear(); });
    });
    rails.forEach(rail => { evaluateRail(rail); observer.observe(rail); });
  }

  /* Product tracks (best sellers, featured): the approved "shop-slider". Card width and gap stay in CSS
     (--per, --gutter), so Swiper uses slidesPerView "auto" and reads the resolved gap from the track's column-gap. */
  function initShopSliders(scope = document) {
    scope.querySelectorAll('[data-shop-slider]').forEach(root => {
      const track = root.querySelector('.swiper');
      if (!track || track.swiper) return;
      const gap = () => parseFloat(getComputedStyle(track).columnGap) || 0;
      new window.Swiper(track, {
        slidesPerView: 'auto',
        spaceBetween: gap(),
        watchOverflow: true,
        grabCursor: true,
        keyboard: { enabled: true, onlyInViewport: true },
        mousewheel: { forceToAxis: true, releaseOnEdges: true, thresholdDelta: 10 },
        navigation: { prevEl: root.querySelector('[data-prev]'), nextEl: root.querySelector('[data-next]') },
        a11y: { enabled: true, slideRole: 'listitem' }, // slides are <li> in a <ul>
        speed: reduce.matches ? 0 : 500,
        on: { resize: s => { if (s.params.spaceBetween !== gap()) { s.params.spaceBetween = gap(); s.update(); } } },
      });
    });
  }

  window.atmocareRails = { init: initCardRails, evaluate: evaluateRail, shop: initShopSliders };
  initCardRails();
  initShopSliders();
})();
