/* Contact page and product enquiry popup: validates the enquiry form and posts it to admin-ajax. The "Enter the Code" challenge is issued
   by the server (single use) and checked there; the browser check only gives instant feedback. */
(() => {
  const form = document.querySelector('[data-contact-form]');
  if (!form) return;
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('[type="submit"]');
  const fields = [...form.querySelectorAll('.field__input')];
  const codeEl = form.querySelector('[data-captcha-code]');
  const codeInput = form.querySelector('#cf-code');

  const codeId = form.querySelector('[name="captcha_id"]');
  const endpoint = form.getAttribute('action');
  let code = '';
  let fresh = false;
  const newCode = async () => {
    code = '';
    codeEl.textContent = '';
    try {
      const body = new FormData();
      body.append('action', 'atmocare_captcha');
      const json = await (await fetch(endpoint, { method: 'POST', body, credentials: 'same-origin' })).json();
      if (!json.success) throw new Error();
      code = json.data.code;
      codeId.value = json.data.id;
      if (!fresh) { // The page may come from the page cache with an expired nonce.
        fresh = true;
        form.elements.nonce.value = json.data.nonce;
        form.elements.started.value = json.data.started;
      }
      codeEl.textContent = code;
      codeEl.setAttribute('aria-label', 'Security code: ' + code.split('').join(' '));
    } catch {
      say(form.dataset.msgFailure, 'error');
    }
  };
  form.querySelector('[data-captcha-refresh]').addEventListener('click', () => {
    newCode();
    codeInput.value = '';
    codeInput.focus();
  });

  let quietTimer = 0;
  const quiet = () => { clearTimeout(quietTimer); status.hidden = true; status.textContent = ''; };
  const say = (msg, tone) => {
    clearTimeout(quietTimer);
    if (tone === 'success') quietTimer = setTimeout(quiet, 8000);
    status.textContent = msg;
    status.dataset.tone = tone;
    status.hidden = false;
  };
  const dialog = form.closest('dialog');
  if (!dialog) newCode();

  // Same rules as inc/validation.php, which repeats them on the server.
  const digits = v => v.replace(/\D/g, '').length;
  const RULES = {
    name: v => /^[\p{L}\p{M}][\p{L}\p{M} .'’-]*$/u.test(v),
    email: v => /^[^\s@<>]+@[^\s@<>]+\.[a-z][a-z0-9-]*[a-z0-9]$/i.test(v),
    phone: v => /^\+?[0-9 ()-]+$/.test(v) && digits(v) >= 7 && digits(v) <= 15,
    location: v => /^[\p{L}\p{M}\p{N} ,.'’()/&-]+$/u.test(v) && /\p{L}/u.test(v),
    comments: v => !/<[/!a-z][^>]*>/i.test(v),
    captcha: v => v.toUpperCase() === code,
    product: v => v !== '',
  };
  const check = input => {
    const value = input.value.trim();
    const empty = value === '';
    const ok = empty ? !input.required : RULES[input.name](value);
    const err = document.getElementById(input.id + '-err');
    if (err && !ok) {
      err.dataset.required ??= err.textContent;
      err.textContent = empty ? err.dataset.required : err.dataset.invalid;
    }
    input.setAttribute('aria-invalid', String(!ok));
    if (err) {
      err.hidden = ok;
      if (ok) input.removeAttribute('aria-describedby');
      else input.setAttribute('aria-describedby', err.id);
    }
    return ok;
  };

  fields.forEach(input => {
    input.addEventListener('blur', () => { if (input.value) check(input); });
    input.addEventListener('input', () => {
      if (input.getAttribute('aria-invalid') === 'true') check(input);
      // The summary message goes once every field is right; a thank-you message goes when a new enquiry is started.
      if (status.dataset.tone === 'success' || !form.querySelector('[aria-invalid="true"]')) quiet();
    });
  });
  const phone = form.querySelector('#cf-phone');
  phone.addEventListener('input', () => { phone.value = phone.value.replace(/[^0-9+ ()-]/g, ''); });

  // Popup: any Enquire button opens it with its product (and the options picked on the product page) chosen.
  if (dialog) {
    const product = form.elements.product;
    const optionsInput = form.elements.options;
    const optionsText = form.querySelector('[data-enquiry-options]');
    const setOptions = text => { optionsInput.value = text; optionsText.textContent = text; optionsText.hidden = !text; };
    product.addEventListener('change', () => setOptions(''));
    document.addEventListener('click', e => {
      const button = e.target.closest('[data-enquire]');
      if (!button) return;
      product.value = button.dataset.enquire;
      const picked = [...(button.closest('form')?.querySelectorAll('.variations select') || [])].filter(s => s.value);
      setOptions(picked.map(s => {
        const label = s.closest('.pd-option')?.querySelector('label')?.firstChild?.textContent.replace(/:\s*$/, '').trim();
        return (label ? label + ': ' : '') + s.selectedOptions[0].textContent.trim();
      }).join(', '));
      quiet();
      fields.forEach(input => { if (input.getAttribute('aria-invalid') === 'true') check(input); });
      dialog.showModal();
      dialog.querySelector('#enq-title').focus();
      if (!code) newCode();
    });
    dialog.querySelector('[data-enquiry-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const bad = fields.filter(input => !check(input));
    if (bad.length) {
      bad[0].focus();
      say(form.dataset.msgInvalid, 'error');
      return;
    }
    const data = new FormData(form);
    submit.disabled = true;
    say(form.dataset.msgSending, 'info');
    try {
      const res = await fetch(endpoint, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json' } });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) {
        if (json.data?.field === 'captcha') codeInput.value = '';
        if (json.data?.field) form.elements.namedItem(json.data.field)?.setAttribute('aria-invalid', 'true');
        throw new Error(json.data?.message || '');
      }
      form.reset();
      fields.forEach(input => input.removeAttribute('aria-invalid'));
      newCode();
      say(json.data?.message || form.dataset.msgSuccess, 'success');
    } catch (err) {
      newCode(); // the server spends a code on every attempt
      say(err.message || form.dataset.msgFailure, 'error');
    } finally {
      submit.disabled = false;
    }
  });
})();
