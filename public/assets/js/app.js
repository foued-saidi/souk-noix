/* Souk Noix — JavaScript (fetch + API REST JSON) */
(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const base = (document.querySelector('meta[name="base-url"]')?.content || '').replace(/\/$/, '');

  async function api(path, method = 'GET', body = null) {
    const res = await fetch(base + path, {
      method,
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: body ? JSON.stringify(body) : null,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) { const err = new Error(data.error || 'Une erreur est survenue.'); err.data = data; throw err; }
    return data;
  }

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  function toast(msg, isError = false) {
    const el = document.getElementById('toast');
    if (!el) return;
    document.getElementById('toast-body').textContent = msg;
    el.classList.toggle('text-bg-danger', isError);
    el.classList.toggle('text-bg-dark', !isError);
    bootstrap.Toast.getOrCreateInstance(el, { delay: 2500 }).show();
  }

  const setCount = (n) => { const b = document.getElementById('cart-count'); if (b) b.textContent = n; };

  // ---- Ajouter au panier (boutons data-add) — délégation d'événements ----
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-add]');
    if (!btn) return;
    const qtyField = btn.dataset.qtyFrom ? document.querySelector(btn.dataset.qtyFrom) : null;
    const qty = Math.max(1, parseInt(qtyField?.value || '1', 10));
    btn.disabled = true;
    try {
      const cart = await api('/api/cart/items', 'POST', { id: Number(btn.dataset.add), qty });
      setCount(cart.count);
      toast('Ajouté au panier.');
    } catch (err) {
      if (err.data?.count !== undefined) setCount(err.data.count);
      toast(err.message, true);
    } finally { btn.disabled = false; }
  });

  // ---- Recherche et filtres en direct sur la boutique ----
  const filters = document.getElementById('filters');
  const grid = document.getElementById('grid');
  if (filters && grid) {
    let timer;
    const card = (p) => `
      <div class="col-6 col-md-4 col-lg-3"><article class="product-card">
        <a href="${esc(p.url)}" class="thumb tint-${p.category_id % 6}">
          ${p.photo ? `<img src="${esc(p.photo)}" alt="${esc(p.designation)}" loading="lazy">` : `<span class="thumb-initial">${esc(p.designation.charAt(0))}</span>`}
          ${p.is_promo ? `<span class="promo-tag">−${p.promo_percent} %</span>` : ''}
        </a>
        <div class="card-body-min">
          <div class="muted small">${esc(p.category)} · ${esc(p.format)}</div>
          <h3 class="h6 mb-1"><a href="${esc(p.url)}">${esc(p.designation)}</a></h3>
          <div class="price-line"><strong>${esc(p.final_price_fmt)}</strong>${p.is_promo ? `<s class="muted small">${esc(p.price_fmt)}</s>` : ''}</div>
          ${p.stock > 0
            ? `<button class="btn btn-sm btn-leaf w-100 mt-2" data-add="${p.id}">Ajouter au panier</button>`
            : `<button class="btn btn-sm btn-outline-secondary w-100 mt-2" disabled>Rupture de stock</button>`}
        </div></article></div>`;

    const refresh = async () => {
      const params = new URLSearchParams(new FormData(filters));
      for (const [k, v] of [...params]) if (!v) params.delete(k);
      try {
        const res = await api('/api/products?' + params.toString());
        grid.innerHTML = res.data.length ? res.data.map(card).join('')
          : '<p class="muted">Aucun produit ne correspond. Essayez un autre mot ou retirez un filtre.</p>';
        document.getElementById('result-count').textContent = `${res.count} produit${res.count > 1 ? 's' : ''}`;
        history.replaceState(null, '', '?' + params.toString());
      } catch (err) { toast(err.message, true); }
    };
    filters.addEventListener('submit', (e) => { e.preventDefault(); refresh(); });
    filters.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(refresh, 250); });
  }

  // ---- Page panier : quantités et suppression ----
  const rows = document.getElementById('cart-rows');
  if (rows) {
    const render = (cart) => {
      setCount(cart.count);
      document.getElementById('cart-total').textContent = cart.total_fmt;
      document.getElementById('sum-count').textContent = cart.count;
      rows.querySelectorAll('tr').forEach((tr) => {
        const item = cart.items.find((i) => i.id === Number(tr.dataset.id));
        if (!item) tr.remove(); else tr.querySelector('.amount').textContent = item.amount_fmt;
      });
      if (!cart.items.length) {
        document.getElementById('cart-full').classList.add('d-none');
        document.getElementById('cart-empty').classList.remove('d-none');
      }
    };
    rows.addEventListener('change', async (e) => {
      const input = e.target.closest('[data-qty]');
      if (!input) return;
      const tr = input.closest('tr');
      try { render(await api('/api/cart/items/' + tr.dataset.id, 'PUT', { qty: parseInt(input.value, 10) || 1 })); }
      catch (err) {
        toast(err.message, true);
        if (err.data?.items) { render(err.data); const it = err.data.items.find((i) => i.id === Number(tr.dataset.id)); if (it) input.value = it.qty; }
      }
    });
    rows.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-remove]');
      if (!btn) return;
      try { render(await api('/api/cart/items/' + btn.closest('tr').dataset.id, 'DELETE')); }
      catch (err) { toast(err.message, true); }
    });
  }

  // ---- Confirmation avant suppression (back office) ----
  document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
  });
})();
