// Survol (équivalent des style-hover de la maquette)
document.querySelectorAll('[data-hover]').forEach(el => {
  const base = el.getAttribute('style') || '';
  const hov = el.dataset.hover;
  el.addEventListener('mouseenter', () => el.setAttribute('style', base + ';' + hov));
  el.addEventListener('mouseleave', () => el.setAttribute('style', base));
});

// PWA : service worker + bouton d'installation
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
}
let deferred = null;
const btns = ['rp-install', 'rp-install-2'].map(id => document.getElementById(id)).filter(Boolean);
const show = on => btns.forEach(b => { b.style.display = on ? 'flex' : 'none'; });
show(false);
window.addEventListener('beforeinstallprompt', e => { e.preventDefault(); deferred = e; show(true); });
window.addEventListener('appinstalled', () => { deferred = null; show(false); });
btns.forEach(b => b.addEventListener('click', async () => {
  if (deferred) { deferred.prompt(); await deferred.userChoice; deferred = null; show(false); return; }
  alert("Sur iPhone : touchez Partager puis « Sur l'écran d'accueil ». Sur ordinateur : utilisez l'icône d'installation de la barre d'adresse.");
}));

// Bouton « remonter » visible en bas de page
const topBtn = document.getElementById('rp-top');
const onScroll = () => { const on = window.scrollY > 600; if (topBtn) { topBtn.style.opacity = on ? 1 : 0; topBtn.style.transform = on ? 'none' : 'translateY(8px)'; topBtn.style.pointerEvents = on ? 'auto' : 'none'; } };
window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

// Fenêtre de contact (bouton flottant)
const modal = document.getElementById('rp-contact-modal');
const card = document.getElementById('contact-form');
const openC = () => { modal.style.display = 'flex'; document.body.style.overflow = 'hidden'; requestAnimationFrame(() => { modal.style.opacity = 1; card.style.transform = 'none'; }); };
const closeC = () => { modal.style.opacity = 0; card.style.transform = 'translateY(16px) scale(.98)'; document.body.style.overflow = ''; setTimeout(() => { modal.style.display = 'none'; }, 250); };
document.getElementById('rp-contact-open')?.addEventListener('click', e => { e.preventDefault(); openC(); });
document.getElementById('rp-contact-close')?.addEventListener('click', closeC);
modal?.addEventListener('click', e => { if (e.target === modal) closeC(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.style.display === 'flex') closeC(); });
if (modal?.dataset.open) openC();

// Apparition progressive des sections
if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
  const els = document.querySelectorAll('[data-reveal]');
  els.forEach(el => { el.style.opacity = 0; el.style.transform = 'translateY(28px)'; el.style.transition = 'opacity .7s ease, transform .8s cubic-bezier(.2,.8,.2,1)'; });
  const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return;
    const el = en.target; el.style.opacity = 1; el.style.transform = 'none';
    el.querySelectorAll('li, article, details, [data-stagger] > *').forEach((c, i) => { c.style.opacity = 0; c.style.transform = 'translateY(16px)'; c.style.transition = 'opacity .5s ease ' + (0.08 * i + 0.15) + 's, transform .6s cubic-bezier(.2,.8,.2,1) ' + (0.08 * i + 0.15) + 's'; requestAnimationFrame(() => requestAnimationFrame(() => { c.style.opacity = 1; c.style.transform = 'none'; setTimeout(() => { c.style.transform = ''; c.style.transition = ''; }, 1400); })); });
    io.unobserve(el);
  }), { threshold: 0.12 });
  els.forEach(el => io.observe(el));
}

// Près de chez vous : pharmacies de garde et box de collecte (via /a-proximite, qui lit l'API RapidPharma)
(() => {
  const form = document.getElementById('rp-near');
  if (!form) return;
  const status = document.getElementById('rp-near-status');
  const list = document.getElementById('rp-near-list');
  const input = document.getElementById('rp-near-q');
  const tabs = [...form.querySelectorAll('[data-kind]')];
  let kind = 'garde';
  let where = null; // {lat, lng} ou {q}

  const paint = () => tabs.forEach(t => {
    const on = t.dataset.kind === kind;
    t.setAttribute('aria-selected', on);
    t.style.background = on ? '#fff' : 'transparent';
    t.style.color = on ? '#0A4A40' : '#55676C';
    t.style.boxShadow = on ? '0 2px 8px -4px rgba(10,74,64,.4)' : 'none';
  });
  paint();

  const el = (tag, style, text) => { const n = document.createElement(tag); if (style) n.setAttribute('style', style); if (text) n.textContent = text; return n; };
  const icon = name => el('span', 'font-size:18px;color:#0B7A68', name);
  const time = iso => new Date(iso).toLocaleString('fr-FR', { weekday: 'long', hour: '2-digit', minute: '2-digit' });

  const card = item => {
    const p = kind === 'box' ? item.pharmacy : item;
    const li = el('li', 'background:#F6F9F8;border:1px solid #E4EAE8;border-radius:20px;padding:18px;display:flex;flex-direction:column;gap:8px');
    const head = el('div', 'display:flex;justify-content:space-between;gap:10px;align-items:flex-start');
    head.append(el('span', 'font:600 16px Poppins;color:#0A4A40', p.name));
    if (p.distance_km !== null) head.append(el('span', 'flex-shrink:0;padding:3px 9px;border-radius:10px;background:#E3F2EE;font:600 12px Poppins;color:#0A6B5A', p.distance_km.toLocaleString('fr-FR') + ' km'));
    li.append(head);
    const place = [p.quartier, p.commune || p.ville].filter(Boolean).join(', ');
    const line = (name, text) => { const r = el('span', 'display:flex;gap:8px;align-items:flex-start;font:400 14px/1.5 Poppins;color:#3E5257'); const i = icon(name); i.className = 'ms'; r.append(i, el('span', '', text)); return r; };
    if (place || p.address) li.append(line('location_on', [p.address, place].filter(Boolean).join(' · ') + (p.landmark ? ' (' + p.landmark + ')' : '')));
    if (kind === 'garde' && item.garde_until) li.append(line('schedule', 'De garde jusqu\'à ' + time(item.garde_until)));
    if (kind === 'box') li.append(line('recycling', item.full ? 'Box pleine pour l\'instant : elle accepte quand même votre dépôt.' : (item.description || 'Box en service')));
    const actions = el('div', 'display:flex;gap:8px;flex-wrap:wrap;margin-top:4px');
    const btn = (href, name, text) => { const a = el('a', 'height:40px;padding:0 14px;border-radius:12px;border:1.5px solid #CFE0DB;background:#fff;color:#0A4A40;font:600 13.5px Poppins;display:flex;align-items:center;gap:6px'); a.href = href; const i = el('span', 'font-size:18px', name); i.className = 'ms'; a.append(i, document.createTextNode(text)); return a; };
    if (p.phone) actions.append(btn('tel:' + p.phone.replace(/\s/g, ''), 'phone_iphone', p.phone));
    if (p.lat !== null && p.lng !== null) { const a = btn('https://www.google.com/maps/dir/?api=1&destination=' + p.lat + ',' + p.lng, 'directions_walk', 'Itinéraire'); a.target = '_blank'; a.rel = 'noopener'; actions.append(a); }
    if (actions.children.length) li.append(actions);
    return li;
  };

  const run = async () => {
    if (!where) return;
    list.replaceChildren();
    status.textContent = 'Recherche en cours…';
    try {
      const r = await fetch('/a-proximite/' + kind + '?' + new URLSearchParams(where), { headers: { Accept: 'application/json' } });
      const body = await r.json().catch(() => ({}));
      if (!r.ok) { status.textContent = body.message || 'La recherche est momentanément indisponible.'; return; }
      const items = body.data || [];
      const label = kind === 'garde' ? ['pharmacie de garde', 'pharmacies de garde'] : ['box de collecte', 'box de collecte'];
      status.textContent = items.length
        ? items.length + ' ' + label[items.length > 1 ? 1 : 0] + (where.lat ? ', les plus proches d\'abord.' : '.')
        : (kind === 'garde' ? 'Aucune pharmacie de garde trouvée' : 'Aucune box de collecte trouvée') + (where.q ? ' pour « ' + where.q + ' ».' : ' pour l\'instant.');
      list.replaceChildren(...items.map(card));
    } catch {
      status.textContent = 'Connexion impossible. Vérifiez votre réseau, puis réessayez.';
    }
  };

  tabs.forEach(t => t.addEventListener('click', () => { kind = t.dataset.kind; paint(); run(); }));
  form.addEventListener('submit', e => {
    e.preventDefault();
    const q = input.value.trim();
    if (!q) { status.textContent = 'Indiquez une commune ou un quartier, ou choisissez « Autour de moi ».'; input.focus(); return; }
    where = { q }; run();
  });
  document.getElementById('rp-near-locate').addEventListener('click', () => {
    if (!navigator.geolocation) { status.textContent = 'Votre navigateur ne donne pas votre position : indiquez une commune.'; return; }
    status.textContent = 'Localisation en cours…';
    navigator.geolocation.getCurrentPosition(
      pos => { where = { lat: pos.coords.latitude.toFixed(4), lng: pos.coords.longitude.toFixed(4) }; input.value = ''; run(); },
      () => { status.textContent = 'Position non disponible. Indiquez plutôt une commune ou un quartier.'; input.focus(); },
      { timeout: 10000, maximumAge: 300000 }
    );
  });
})();
