(() => {
  const SF = window.SF;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  const post = (path, data) =>
    fetch(`${SF.base}/api/${path}`, {
      method: 'POST',
      credentials: 'same-origin',
      keepalive: true,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ ...data, csrf: SF.csrf, url: location.href }),
    }).then(async (r) => {
      const j = await r.json().catch(() => ({}));
      if (!r.ok) throw new Error(j.error || 'Something went wrong. Please try again.');
      return j;
    });

  const uid = (p) => `${p}_${Date.now().toString(36)}${Math.random().toString(36).slice(2, 10)}`;

  // Browser Pixel + server (Conversions API) with one shared event ID.
  const track = (event, data = {}, id = uid(event)) => {
    if (!SF.pixel) return;
    window.fbq?.('track', event, data, { eventID: id });
    post('track.php', { event, event_id: id, value: data.value }).catch(() => {});
  };

  // PageView was already fired in the page head; send only the server copy, after the Pixel set its cookies.
  if (SF.pixel) setTimeout(() => post('track.php', { event: 'PageView', event_id: SF.pageEventId }).catch(() => {}), 800);
  const viewed = $('[data-view-content]');
  if (viewed) track('ViewContent', { content_name: viewed.dataset.viewContent || 'Donation page', currency: 'INR', value: +viewed.dataset.price || 0 });
  $$('[data-track="Contact"]').forEach((a) => a.addEventListener('click', () => track('Contact')));

  // ---- cart (kept in this browser) ----
  const readCart = () => {
    try { return JSON.parse(localStorage.getItem('sf_cart') || '[]').map(Number).filter(Boolean); } catch { return []; }
  };
  const writeCart = (ids) => {
    localStorage.setItem('sf_cart', JSON.stringify(ids));
    $$('[data-cart-count]').forEach((n) => (n.textContent = ids.length));
  };
  if (window.SF_ORDER_DONE) writeCart([]);
  writeCart(readCart());

  const addToCart = (id, price) => {
    const ids = readCart();
    if (ids.includes(id)) return;
    writeCart([...ids, id]);
    track('AddToCart', { value: price, currency: 'INR', content_ids: [id], content_type: 'product' });
  };
  $$('[data-add]').forEach((b) =>
    b.addEventListener('click', () => {
      addToCart(+b.dataset.add, +b.dataset.price);
      b.textContent = 'Added ✓';
    })
  );
  $$('[data-buy]').forEach((b) =>
    b.addEventListener('click', () => {
      addToCart(+b.dataset.buy, +b.dataset.price);
      location.href = `${SF.base}/cart`;
    })
  );

  const cartBox = $('[data-cart]');
  const drawCart = () => {
    const books = window.SF_BOOKS || [];
    const picked = books.filter((b) => readCart().includes(b.id));
    writeCart(picked.map((b) => b.id));
    $('[data-cart-empty]').hidden = picked.length > 0;
    cartBox.hidden = picked.length === 0;
    const list = $('[data-cart-list]');
    list.textContent = '';
    picked.forEach((b) => {
      const row = document.createElement('div');
      row.className = 'cart-row';
      const title = document.createElement('span');
      title.textContent = b.title;
      const price = document.createElement('b');
      price.textContent = `₹${b.price.toLocaleString('en-IN')}`;
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.textContent = 'Remove';
      remove.addEventListener('click', () => { writeCart(readCart().filter((id) => id !== b.id)); drawCart(); });
      row.append(title, price, remove);
      list.append(row);
    });
    const total = picked.reduce((n, b) => n + b.price, 0).toLocaleString('en-IN');
    $$('[data-for]', cartBox).forEach((label) => {
      const ids = label.dataset.for ? label.dataset.for.split(',').map(Number) : [];
      const needed = !ids.length || picked.some((b) => ids.includes(b.id));
      label.hidden = !needed;
      $('input', label).disabled = !needed;
    });
    $('[data-cart-total]').textContent = `₹${total}`;
    $('[type=submit]', cartBox).textContent = `BUY NOW ₹${total}`;
  };
  if (cartBox) drawCart();

  const menu = $('.menu-btn');
  menu?.addEventListener('click', () => {
    const open = $('.nav').classList.toggle('open');
    menu.setAttribute('aria-expanded', open);
  });

  const loadScript = (src) =>
    new Promise((ok, fail) => {
      const el = document.createElement('script');
      el.src = src;
      el.onload = ok;
      el.onerror = () => fail(new Error('Could not load the donation window. Check your internet.'));
      document.head.appendChild(el);
    });

  const say = (form, text, ok = false) => {
    const p = $('.form-msg', form);
    p.textContent = text;
    p.classList.toggle('ok', ok);
  };

  $$('.amount-form').forEach((form) => {
    const input = form.elements.amount;
    const label = $('[data-label]', form);
    const update = () => {
      label.textContent = +input.value > 0 ? `DONATE ₹${(+input.value).toLocaleString('en-IN')} ❤️` : 'SELECT AN AMOUNT';
      $$('[data-amount]', form).forEach((b) => b.classList.toggle('on', b.dataset.amount === input.value));
    };
    $$('[data-amount]', form).forEach((b) => b.addEventListener('click', () => { input.value = b.dataset.amount; update(); }));
    input.addEventListener('input', update);
    update();
  });

  $$('.sponsor').forEach((form) => {
    const qty = form.elements.qty;
    const update = (n) => {
      qty.value = Math.min(100, Math.max(1, n || 1));
      $('[data-total]', form).textContent = (qty.value * qty.dataset.price).toLocaleString('en-IN');
    };
    $$('[data-step]', form).forEach((b) => b.addEventListener('click', () => update(+qty.value + +b.dataset.step)));
    qty.addEventListener('change', () => update(+qty.value));
  });

  $$('.donate-form').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const data = Object.fromEntries(new FormData(form));
      if (!data.name.trim() || data.phone.replace(/\D/g, '').length < 10) return say(form, 'Please enter your name and mobile number.');
      const shop = form.classList.contains('checkout-form');
      if (shop && !/^\S+@\S+\.\S+$/.test(data.email)) return say(form, 'Please enter your email.');
      if (form.dataset.live !== '1') return say(form, `Online ${shop ? 'ordering' : 'donation'} is not active yet. Please try again soon.`);
      const empty = $$('input[required]', form).find((i) => !i.disabled && !i.value.trim());
      if (empty) return say(form, `Please fill: ${empty.parentElement.textContent.trim()}`);
      if (shop) data.books = readCart();

      const button = $('[type=submit]', form);
      button.disabled = true;
      say(form, 'Opening secure checkout…', true);
      try {
        const order = await post('order.php', data);
        track('InitiateCheckout', { value: order.amount, currency: 'INR' });

        if (order.gateway === 'razorpay') {
          await loadScript('https://checkout.razorpay.com/v1/checkout.js');
          new window.Razorpay({
            key: order.key,
            order_id: order.order_id,
            amount: order.amount * 100,
            currency: 'INR',
            name: SF.name,
            description: order.description,
            prefill: order.prefill,
            theme: { color: '#f7922a' },
            handler: async (res) => {
              say(form, 'Confirming…', true);
              try {
                location.href = (await post('verify.php', res)).thank_you;
              } catch {
                location.href = order.thank_you;
              }
            },
            modal: { ondismiss: () => { button.disabled = false; say(form, ''); } },
          }).open();
        } else {
          await loadScript('https://sdk.cashfree.com/js/v3/cashfree.js');
          await window.Cashfree({ mode: SF.cashfreeMode }).checkout({ paymentSessionId: order.session, redirectTarget: '_self' });
        }
      } catch (err) {
        button.disabled = false;
        say(form, err.message);
      }
    });
  });

  $$('.contact-form').forEach((form) =>
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const button = $('[type=submit]', form);
      button.disabled = true;
      try {
        const res = await post('contact.php', Object.fromEntries(new FormData(form)));
        if (res.event_id) window.fbq?.('track', 'Lead', {}, { eventID: res.event_id });
        form.reset();
        say(form, 'Thank you! We will contact you soon.', true);
      } catch (err) {
        say(form, err.message);
      }
      button.disabled = false;
    })
  );

  // Fire the browser Purchase once per donation, even if the thank-you page is reloaded.
  const p = window.SF_PURCHASE;
  if (p && window.fbq && !localStorage.getItem(p.id)) {
    window.fbq('track', 'Purchase', { value: p.value, currency: 'INR', content_name: p.name }, { eventID: p.id });
    localStorage.setItem(p.id, '1');
  }
})();
