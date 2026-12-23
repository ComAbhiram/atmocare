/* Approved product interactions, backed by WooCommerce variation data and forms. */
(() => {
  'use strict';
  const page = document.querySelector('.atmocare-product');
  if (!page) return;
  const all = (selector, root = page) => [...root.querySelectorAll(selector)];

  const main = page.querySelector('[data-gallery-img]');
  const thumbs = all('[data-thumb]');
  const originalImage = main ? Object.fromEntries(['src', 'srcset', 'sizes', 'alt', 'width', 'height'].map(key => [key, main.getAttribute(key) || ''])) : null;
  const tags = new Map(thumbs.map(thumb => {
    try { return [thumb, JSON.parse(thumb.dataset.colours || '[]')]; }
    catch { return [thumb, []]; }
  }));
  const paintImage = image => {
    if (!main || !image.src) return;
    ['srcset', 'sizes', 'width', 'height', 'alt', 'src'].forEach(key => {
      if (image[key]) main.setAttribute(key, image[key]);
      else main.removeAttribute(key);
    });
  };
  const markThumb = active => thumbs.forEach(thumb => {
    thumb.setAttribute('aria-pressed', String(thumb === active));
    if (thumb === active) thumb.setAttribute('aria-current', 'true');
    else thumb.removeAttribute('aria-current');
    if (thumb === active) revealThumb(thumb);
  });
  /* Thumbnails: one row that scrolls (touch, wheel, keyboard); the arrows appear only when it overflows. */
  const rail = page.querySelector('[data-thumbs]');
  const railButtons = ['prev', 'next'].map(name => page.querySelector(`[data-thumbs-${name}]`));
  const smooth = () => (window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');
  const syncRail = () => {
    if (!rail) return;
    const end = rail.scrollWidth - rail.clientWidth;
    railButtons[0].hidden = end < 2 || rail.scrollLeft < 2;
    railButtons[1].hidden = end < 2 || rail.scrollLeft > end - 2;
  };
  const revealThumb = thumb => {
    const box = thumb.getBoundingClientRect();
    const view = rail.getBoundingClientRect();
    if (box.left < view.left) rail.scrollBy({ left: box.left - view.left - 8, behavior: smooth() });
    else if (box.right > view.right) rail.scrollBy({ left: box.right - view.right + 8, behavior: smooth() });
  };
  if (rail) {
    railButtons.forEach((button, index) => button.addEventListener('click', () => rail.scrollBy({ left: (index ? 1 : -1) * rail.clientWidth * .8, behavior: smooth() })));
    rail.addEventListener('scroll', syncRail, { passive: true });
    new ResizeObserver(syncRail).observe(rail);
  }
  // A variation with its own gallery shows only those images; any other choice shows the product's images.
  const filterThumbs = variation => {
    const own = (variation?.gallery_image_ids || []).map(String);
    if (own.length && variation.image_id) own.push(String(variation.image_id));
    thumbs.forEach(thumb => {
      const item = thumb.closest('li');
      item.hidden = own.length ? !own.includes(thumb.dataset.imageId) : item.hasAttribute('data-variation-only');
    });
    syncRail();
  };
  const showThumb = thumb => {
    paintImage({ src: thumb.dataset.thumb, srcset: thumb.dataset.srcset, sizes: thumb.dataset.sizes, alt: thumb.dataset.alt, width: thumb.dataset.width, height: thumb.dataset.height });
    markThumb(thumb);
  };
  // The approved gallery keeps every image visible; a colour change only moves the stage to that colour's image.
  const filterGallery = (colour = '', variation = null) => {
    filterThumbs(variation);
    const match = variation && thumbs.find(thumb => thumb.dataset.imageId === String(variation.image_id));
    const first = colour && thumbs.find(thumb => tags.get(thumb).includes(colour));
    if (match) showThumb(match);
    else if (variation?.image?.src) { paintImage(variation.image); markThumb(null); }
    else if (first) showThumb(first);
    else if (originalImage) { paintImage(originalImage); markThumb(thumbs[0]); }
  };
  thumbs.forEach(thumb => {
    thumb.addEventListener('click', () => {
      showThumb(thumb);
      // A single-colour image also selects that colour, as in the approved page.
      const colours = tags.get(thumb);
      const select = colours.length === 1 && page.querySelector('.variations_form select[name="attribute_pa_colour"]');
      const option = select && [...select.options].find(item => item.value === colours[0]);
      if (option && !option.disabled && select.value !== option.value) window.jQuery?.(select).val(option.value).trigger('change');
    });
    thumb.addEventListener('keydown', event => {
      const visible = thumbs.filter(item => !item.closest('li').hidden);
      const index = visible.indexOf(thumb);
      const next = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: visible.length - 1 }[event.key];
      if (next === undefined) return;
      event.preventDefault();
      const target = visible[(next + visible.length) % visible.length];
      target.focus();
      showThumb(target);
    });
  });

  const updateQuantity = input => {
    const wrapper = input.closest('.pd-quantity');
    if (!wrapper) return;
    const minimum = Math.max(1, Number(input.min) || 1);
    const maximum = input.max === '' ? Infinity : Number(input.max);
    const step = input.step === 'any' ? 1 : Number(input.step) || 1;
    const number = Number(input.value);
    const rounded = minimum + Math.round(((Number.isFinite(number) ? number : minimum) - minimum) / step) * step;
    input.value = String(Math.min(maximum, Math.max(minimum, Number(rounded.toFixed(6)))));
    wrapper.querySelector('[data-qty-dec]').disabled = input.readOnly || Number(input.value) <= minimum;
    wrapper.querySelector('[data-qty-inc]').disabled = input.readOnly || Number(input.value) >= maximum;
  };
  all('[data-qty-input]').forEach(input => {
    const wrapper = input.closest('.pd-quantity');
    wrapper.querySelector('[data-qty-dec]').addEventListener('click', () => {
      input.value = String(Number(input.value) - (Number(input.step) || 1));
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    wrapper.querySelector('[data-qty-inc]').addEventListener('click', () => {
      input.value = String(Number(input.value) + (Number(input.step) || 1));
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    input.addEventListener('change', () => updateQuantity(input));
    updateQuantity(input);
  });

  if (window.jQuery) window.jQuery(function ($) {
    all('.variations_form').forEach(form => {
      const $form = $(form);
      const select = form.querySelector('select[name="attribute_pa_colour"]');
      const price = page.querySelector('[data-product-price]');
      const initialPrice = price?.innerHTML || '';
      const buttons = all('.single_add_to_cart_button', form);
      let currentVariation = null;
      const enabled = on => buttons.forEach(button => { button.disabled = !on; });
      const matches = variation => all('.variations select', form).every(field => {
        const attribute = variation.attributes[field.name];
        return !field.value || !attribute || attribute === field.value;
      });
      const complete = () => all('.variations select', form).every(field => !!field.value);
      // The swatches come from the Variation Swatches plugin; the label names the chosen option.
      const syncLabels = () => all('.variations select', form).forEach(field => {
        const label = field.closest('.pd-option')?.querySelector('[data-option-name]');
        if (label) label.textContent = field.value ? field.selectedOptions[0].textContent : '';
      });
      const restore = () => {
        currentVariation = null;
        enabled(false);
        if (price) { price.innerHTML = initialPrice; price.hidden = !initialPrice.trim(); }
        filterGallery(select?.value || '');
        syncLabels();
      };
      $form.on('woocommerce_update_variation_values.atmocare wc_variation_form.atmocare', syncLabels);
      $form.on('change.atmocare', '.variations select', () => {
        enabled(false);
        syncLabels();
      });
      $form.on('found_variation.atmocare', (event, variation) => {
        currentVariation = variation;
        if (price) {
          price.innerHTML = variation.atmocare_price_html ?? variation.price_html ?? '';
          price.hidden = !price.innerHTML.trim();
        }
        filterGallery(select?.value || '', variation);
        syncLabels();
      });
      $form.on('show_variation.atmocare', (event, variation, purchasable) => {
        // Native events are delayed; an older selection must not enable either button.
        const current = currentVariation?.variation_id === variation.variation_id && complete() && matches(variation);
        enabled(!!current && !!purchasable && variation.variation_is_active);
        const input = form.querySelector('[data-qty-input]');
        if (input && current) {
          const individually = variation.is_sold_individually === 'yes';
          input.min = String(Math.max(1, Number(variation.min_qty) || 1));
          input.max = individually ? '1' : (variation.max_qty === '' ? '' : String(variation.max_qty));
          input.closest('.pd-quantity').hidden = individually;
          updateQuantity(input);
        }
      });
      $form.on('reset_data.atmocare hide_variation.atmocare', restore);
      // Handle keyboard submits as well as button clicks; server validation is unchanged.
      form.addEventListener('submit', event => {
        const id = form.querySelector('input.variation_id')?.value;
        if (!currentVariation || !complete() || !matches(currentVariation) || String(currentVariation.variation_id) !== id || buttons.some(button => button.disabled) || !currentVariation.is_in_stock || !currentVariation.is_purchasable) event.preventDefault();
      });
      $form.on('reset_focus.atmocare', () => {
        form.querySelector('.variable-item:not(.disabled)')?.focus();
      });
      syncLabels();
      // WooCommerce initializes once. Recheck in case it resolved defaults before this script.
      $form.trigger('check_variations');
    });
  });

  all('[data-tabs]').forEach(list => {
    const tabs = all('[role="tab"]', list);
    const activate = tab => {
      tabs.forEach(item => {
        const selected = item === tab;
        item.setAttribute('aria-selected', String(selected));
        item.tabIndex = selected ? 0 : -1;
        const panel = document.getElementById(item.getAttribute('aria-controls'));
        if (panel) panel.hidden = !selected;
      });
    };
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activate(tab));
      tab.addEventListener('keydown', event => {
        const next = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1 }[event.key];
        if (next === undefined) return;
        event.preventDefault();
        const target = tabs[(next + tabs.length) % tabs.length];
        activate(target);
        target.focus();
      });
    });
    const showHash = () => {
      const hash = window.location.hash;
      const reviews = tabs.find(tab => tab.id === 'reviews-tab');
      if (reviews && /^#(reviews|review_form|comment-|respond)/.test(hash)) activate(reviews);
      else {
        const match = tabs.find(tab => `#${tab.getAttribute('aria-controls')}` === hash);
        if (match) activate(match);
      }
    };
    activate(tabs[0]);
    showHash();
    window.addEventListener('hashchange', showHash);
  });

  all('[data-share-menu]').forEach(menu => {
    const toggle = menu.querySelector('[data-share-toggle]');
    const list = menu.querySelector('.pd-share__list');
    const setOpen = on => {
      menu.toggleAttribute('data-open', on);
      toggle.setAttribute('aria-expanded', String(on));
      list.hidden = !on;
    };
    setOpen(false);
    toggle.addEventListener('click', () => setOpen(!menu.hasAttribute('data-open')));
    menu.addEventListener('mouseenter', () => { if (window.matchMedia('(hover: hover)').matches) setOpen(true); });
    menu.addEventListener('mouseleave', () => { if (!menu.contains(document.activeElement)) setOpen(false); });
    menu.addEventListener('focusout', event => { if (!menu.contains(event.relatedTarget)) setOpen(false); });
    document.addEventListener('click', event => { if (!menu.contains(event.target)) setOpen(false); });
    menu.addEventListener('keydown', event => {
      if (event.key === 'Escape') { event.preventDefault(); setOpen(false); toggle.focus(); }
    });
    const copy = menu.querySelector('[data-share-copy]');
    copy?.addEventListener('click', async () => {
      let success = false;
      try { await navigator.clipboard.writeText(copy.dataset.shareCopy); success = true; } catch { /* Announce the fallback. */ }
      const message = success ? copy.dataset.copied : copy.dataset.copyFailed;
      menu.querySelector('[data-share-status]').textContent = message;
      if (typeof window.atmocareToast === 'function') window.atmocareToast(message);
    });
  });

  /* Review form: one message under each field that needs attention. The listener is on window (capture) so it runs
     before recaptcha.js, which listens on document. The server repeats every check. */
  const review = page.querySelector('#commentform');
  if (review) {
    review.noValidate = true;
    const rates = all('input[type="radio"][name="rating"]', review);
    const inputs = all('#comment, #author, #email', review);
    const mark = (targets, id, ok) => {
      const error = document.getElementById(id + '-err');
      if (error) error.hidden = ok;
      targets.forEach(target => {
        target.setAttribute('aria-invalid', String(!ok));
        if (!ok && error) target.setAttribute('aria-describedby', error.id);
        else target.removeAttribute('aria-describedby');
      });
      return ok;
    };
    const checkRating = () => !rates.length || mark(rates, 'rating', !rates[0].required || rates.some(rate => rate.checked));
    // Same rules as inc/validation.php.
    const RULES = {
      comment: v => !/<[/!a-z][^>]*>/i.test(v),
      author: v => /^[\p{L}\p{M}][\p{L}\p{M} .'’-]*$/u.test(v),
      email: v => /^[^\s@<>]+@[^\s@<>]+\.[a-z][a-z0-9-]*[a-z0-9]$/i.test(v),
    };
    const checkInput = input => {
      const value = input.value.trim();
      const error = document.getElementById(input.id + '-err');
      if (error?.dataset.invalid) {
        error.dataset.required ??= error.textContent;
        error.textContent = value ? error.dataset.invalid : error.dataset.required;
      }
      return mark([input], input.id, value ? RULES[input.id](value) : !input.required);
    };
    rates.forEach(rate => rate.addEventListener('change', checkRating));
    inputs.forEach(input => input.addEventListener('input', () => { if (input.getAttribute('aria-invalid') === 'true') checkInput(input); }));
    window.addEventListener('submit', event => {
      if (event.target !== review) return;
      const bad = [...(checkRating() ? [] : [rates[rates.length - 1]]), ...inputs.filter(input => !checkInput(input))];
      if (!bad.length) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      bad[0].focus();
    }, true);
  }
})();
