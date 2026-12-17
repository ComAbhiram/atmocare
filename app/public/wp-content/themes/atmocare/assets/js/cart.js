/* Cart page: the − / + buttons step the quantity; any quantity change submits WooCommerce's cart form (update_cart),
   so totals are always the server's. The Update Cart button stays as the no-JavaScript path. */
(() => {
  const form = document.querySelector('[data-cart-form]');
  if (!form) return;
  const submit = form.querySelector('[data-cart-update]');
  let timer;
  const send = () => { clearTimeout(timer); timer = setTimeout(() => form.requestSubmit(submit), 500); };
  form.querySelectorAll('.cart-item .qty').forEach(box => {
    const input = box.querySelector('.qty__input');
    box.querySelectorAll('[data-step]').forEach(btn => btn.addEventListener('click', () => {
      const max = Number(input.max) || 99;
      input.value = Math.min(max, Math.max(1, (Number(input.value) || 1) + Number(btn.dataset.step)));
      send();
    }));
    input.addEventListener('change', send);
  });
  submit.classList.add('visually-hidden');
})();
