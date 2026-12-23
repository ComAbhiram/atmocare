/* Checkout additions on top of WooCommerce's checkout.js: the ship-to radios show the shipping fields, the coupon
   field in the summary applies codes through WooCommerce's apply_coupon endpoint, and the Place Order lock icon is
   put back after WooCommerce resets the button text. */
(() => {
  const $ = window.jQuery;
  const params = window.wc_checkout_params;
  if (!$ || !params) return;
  const body = $(document.body);

  // ship to billing / to a different address
  const fields = document.querySelector('[data-ship-fields]');
  document.querySelectorAll('[data-ship-option]').forEach(opt => opt.addEventListener('change', () => {
    const on = opt.value === '1' && opt.checked;
    fields.hidden = !on;
    fields.disabled = !on;
    if (on) fields.querySelector('input:not([type=hidden]), select')?.focus();
    body.trigger('update_checkout');
  }));

  // "Use a saved address": fills the fields of that section
  document.querySelectorAll('[data-saved-address]').forEach(list => list.addEventListener('change', () => {
    if (!list.value) return;
    const type = list.dataset.savedAddress;
    const address = list.value === 'new' ? {} : JSON.parse(list.value);
    // The shipping form has one Name field.
    if (type === 'shipping' && address.first_name) address.first_name = `${address.first_name} ${address.last_name}`.trim();
    ['first_name', 'last_name', 'phone', 'address_1', 'state', 'city', 'postcode'].forEach(key => {
      const field = document.getElementById(`${type}_${key}`);
      if (field) $(field).val(address[key] || '').trigger('change');
    });
    if (list.value === 'new') document.getElementById(`${type}_first_name`)?.focus();
    body.trigger('update_checkout');
  }));

  // "Save this address": keeps the typed address in the account without placing the order
  document.querySelectorAll('[data-save-address]').forEach(button => button.addEventListener('click', async () => {
    const note = button.nextElementSibling;
    const type = button.dataset.saveAddress;
    const data = new FormData();
    data.append('action', 'atmocare_save_address');
    data.append('nonce', button.dataset.nonce);
    data.append('type', type);
    button.closest('fieldset, [data-ship-fields]').querySelectorAll(`[name^="${type}_"]`).forEach(field => data.append(field.name, field.value));
    button.disabled = true;
    let ok = false, text = '';
    try {
      const json = await (await fetch(params.ajax_url, { method: 'POST', body: data, credentials: 'same-origin' })).json();
      ok = !!json.success;
      text = typeof json.data === 'string' ? json.data : '';
    } catch { /* the message below covers it */ }
    note.textContent = text || 'The address could not be saved. Please try again.';
    note.dataset.tone = ok ? 'success' : 'error';
    note.hidden = false;
    button.disabled = false;
  }));

  // "Create an account" in the login notice
  document.querySelector('[data-create-account]')?.addEventListener('click', event => {
    const box = document.getElementById('createaccount');
    if (!box) return;
    event.preventDefault();
    if (!box.checked) $(box).prop('checked', true).trigger('change');
    box.closest('.woocommerce-account-fields').scrollIntoView({ block: 'center', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    box.focus({ preventScroll: true });
  });

  // coupon
  const input = document.querySelector('[data-coupon-input]');
  const btn = document.querySelector('[data-coupon-apply]');
  const msg = document.querySelector('[data-coupon-msg]');
  const say = (text, tone) => { msg.textContent = text; msg.dataset.tone = tone; msg.hidden = !text; };
  const apply = () => {
    const code = input.value.trim();
    if (!code) { input.focus(); return; }
    btn.disabled = true;
    $.post(params.wc_ajax_url.toString().replace('%%endpoint%%', 'apply_coupon'), { security: params.apply_coupon_nonce, coupon_code: code })
      .done(html => {
        const box = document.createElement('div');
        box.innerHTML = html;
        const error = box.querySelector('.woocommerce-error, [role="alert"].is-error, .is-error');
        say(box.textContent.trim().replace(/\s+/g, ' '), error ? 'error' : 'success');
        if (!error) { input.value = ''; body.trigger('applied_coupon_in_checkout', [code]); }
        body.trigger('update_checkout', { update_shipping_method: false });
      })
      .fail(() => say(input.dataset.failed || 'The coupon could not be applied. Please try again.', 'error'))
      .always(() => { btn.disabled = false; });
  };
  if (input && btn) {
    btn.addEventListener('click', apply);
    input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
    input.addEventListener('input', () => { if (msg.dataset.tone === 'error') say('', ''); });
  }

  // WooCommerce sets #place_order's text on load and on payment changes, which drops the icon
  const button = document.getElementById('place_order');
  const icon = button && button.querySelector('svg')?.cloneNode(true);
  const restore = () => {
    const b = document.getElementById('place_order');
    if (icon && b && !b.querySelector('svg')) b.prepend(icon.cloneNode(true));
  };
  body.on('updated_checkout payment_method_selected', restore);
  document.addEventListener('change', e => { if (e.target.name === 'payment_method') setTimeout(restore); });
  restore();
})();
