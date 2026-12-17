/* Contact page: validates the enquiry form (including the "Enter the Code" check) and posts it to admin-ajax.
   The code check runs in the browser only; the server adds a nonce, honeypot, minimum fill time and rate limit. */
(() => {
  const form = document.querySelector('[data-contact-form]');
  if (!form) return;
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('[type="submit"]');
  const fields = [...form.querySelectorAll('.field__input[required]')];
  const codeEl = form.querySelector('[data-captcha-code]');
  const codeInput = form.querySelector('#cf-code');

  const CHARS = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
  let code = '';
  const newCode = () => {
    code = Array.from({ length: 5 }, () => CHARS[Math.floor(Math.random() * CHARS.length)]).join('');
    codeEl.textContent = code;
    codeEl.setAttribute('aria-label', 'Security code: ' + code.split('').join(' '));
  };
  newCode();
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
    data.delete('captcha');
    submit.disabled = true;
    say(form.dataset.msgSending, 'info');
    try {
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json' } });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.success) throw new Error(json.data?.message || '');
      form.reset();
      fields.forEach(input => input.removeAttribute('aria-invalid'));
      newCode();
      say(json.data?.message || form.dataset.msgSuccess, 'success');
    } catch (err) {
      say(err.message || form.dataset.msgFailure, 'error');
    } finally {
      submit.disabled = false;
    }
  });
})();
