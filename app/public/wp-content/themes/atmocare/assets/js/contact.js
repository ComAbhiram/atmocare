/* Contact page: validates the enquiry form and posts it to admin-ajax. The "Enter the Code" challenge is issued
   by the server (single use) and checked there; the browser check only gives instant feedback. */
(() => {
  const form = document.querySelector('[data-contact-form]');
  if (!form) return;
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('[type="submit"]');
  const fields = [...form.querySelectorAll('.field__input[required]')];
  const codeEl = form.querySelector('[data-captcha-code]');
  const codeInput = form.querySelector('#cf-code');

  const codeId = form.querySelector('[name="captcha_id"]');
  const endpoint = form.getAttribute('action');
  let code = '';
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

  const say = (msg, tone) => {
    status.textContent = msg;
    status.dataset.tone = tone;
    status.hidden = false;
  };
  newCode();

  const check = input => {
    let ok = input.checkValidity() && input.value.trim() !== '';
    if (input === codeInput) ok = input.value.trim().toUpperCase() === code;
    const err = document.getElementById(input.id + '-err');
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
    input.addEventListener('input', () => { if (input.getAttribute('aria-invalid') === 'true') check(input); });
  });
  const phone = form.querySelector('#cf-phone');
  phone.addEventListener('input', () => { phone.value = phone.value.replace(/[^0-9+ ]/g, ''); });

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
        if (json.data?.field === 'captcha') { codeInput.value = ''; codeInput.setAttribute('aria-invalid', 'true'); }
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
