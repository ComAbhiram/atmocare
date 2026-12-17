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
  });
  const showThumb = thumb => {
    paintImage({ src: thumb.dataset.thumb, srcset: thumb.dataset.srcset, sizes: thumb.dataset.sizes, alt: thumb.dataset.alt, width: thumb.dataset.width, height: thumb.dataset.height });
    markThumb(thumb);
  };
  // The approved gallery keeps every image visible; a colour change only moves the stage to that colour's image.
  const filterGallery = (colour = '', variation = null) => {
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
      const radio = colours.length === 1 && page.querySelector(`.variations_form [data-colour="${CSS.escape(colours[0])}"]`);
      if (radio && !radio.checked && !radio.disabled) { radio.checked = true; radio.dispatchEvent(new Event('change', { bubbles: true })); }
    });
    thumb.addEventListener('keydown', event => {
      const visible = thumbs;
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
      const radios = all('[data-colour]', form);
      const price = page.querySelector('[data-product-price]');
      const initialPrice = price?.innerHTML || '';
      const variations = $form.data('product_variations');
      const buttons = all('.single_add_to_cart_button', form);
      let currentVariation = null;
      const enabled = on => buttons.forEach(button => { button.disabled = !on; });
      const matches = (variation, colour = null) => all('.variations select', form).every(field => {
        const value = field === select && colour !== null ? colour : field.value;
        const attribute = variation.attributes[field.name];
        return !value || !attribute || attribute === value;
      });
      const complete = () => all('.variations select', form).every(field => !!field.value);
      const syncSwatches = () => {
        if (!select) return;
        radios.forEach(radio => {
          const option = [...select.options].find(item => item.value === radio.value);
          const usable = Array.isArray(variations) && variations.some(variation =>
            variation.is_purchasable && variation.is_in_stock && variation.variation_is_active && variation.variation_is_visible && matches(variation, radio.value));
          radio.disabled = !option || option.disabled || !usable;
          radio.checked = radio.value === select.value;
        });
        const selected = radios.find(radio => radio.checked);
        const label = form.querySelector('[data-colour-name]');
        if (label) label.textContent = selected?.dataset.colourLabel || '';
      };
      const restore = () => {
        currentVariation = null;
        enabled(false);
        if (price) { price.innerHTML = initialPrice; price.hidden = !initialPrice.trim(); }
        filterGallery(select?.value || '');
        syncSwatches();
      };
      if (select && radios.length && Array.isArray(variations)) {
        form.querySelector('[data-colour-select]').hidden = true;
        form.querySelector('.pd-swatches').hidden = false;
        radios.forEach(radio => radio.addEventListener('change', () => {
          if (radio.checked && !radio.disabled) $(select).val(radio.value).trigger('change');
        }));
      }
      $form.on('woocommerce_update_variation_values.atmocare wc_variation_form.atmocare', syncSwatches);
      $form.on('change.atmocare', '.variations select', () => {
        enabled(false);
        syncSwatches();
      });
      $form.on('found_variation.atmocare', (event, variation) => {
        currentVariation = variation;
        if (price) {
          price.innerHTML = variation.atmocare_price_html ?? variation.price_html ?? '';
          price.hidden = !price.innerHTML.trim();
        }
        filterGallery(select?.value || '', variation);
        syncSwatches();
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
        const first = radios.find(radio => !radio.disabled);
        if (first) first.focus();
      });
      syncSwatches();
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
})();
