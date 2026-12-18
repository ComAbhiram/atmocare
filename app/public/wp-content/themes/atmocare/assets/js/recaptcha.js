/* Google reCAPTCHA v3 for the protected forms (inc/recaptcha.php). Google's script loads on the first interaction
   with one of the forms, not with the page, so it costs nothing on pages where no form is used. On submit a fresh
   token is put in the form (tokens are single-use and expire after two minutes), then the submit continues. */
(() => {
  const cfg = window.atmocareRecaptcha;
  if (!cfg || !cfg.key) return;
  let loading;
  const load = () => loading || (loading = new Promise((resolve, reject) => {
    const s = document.createElement('script');
    s.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(cfg.key);
    s.async = true;
    s.onload = () => window.grecaptcha.ready(resolve);
    s.onerror = reject;
    document.head.appendChild(s);
  }));
  const actionOf = form => {
    for (const [selector, action] of Object.entries(cfg.forms)) if (form.matches(selector)) return action;
    return null;
  };
  document.addEventListener('focusin', e => {
    const form = e.target.closest && e.target.closest('form');
    if (form && actionOf(form)) load().catch(() => {});
  });
  document.addEventListener('submit', async e => {
    const form = e.target;
    const action = actionOf(form);
    if (!action) return;
    if (form.dataset.recaptchaReady === '1') { delete form.dataset.recaptchaReady; return; }
    e.preventDefault();
    e.stopImmediatePropagation();
    try {
      await load();
      const token = await window.grecaptcha.execute(cfg.key, { action });
      let input = form.querySelector('input[name="g-recaptcha-response"]');
      if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'g-recaptcha-response';
        form.appendChild(input);
      }
      input.value = token;
    } catch (err) { /* the server rejects the form with a clear message */ }
    form.dataset.recaptchaReady = '1';
    form.requestSubmit(e.submitter && e.submitter.form === form ? e.submitter : undefined);
  }, true);
})();
