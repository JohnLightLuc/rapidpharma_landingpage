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

// Fenêtre de contact (bouton flottant, ou « Inscrire mon officine » avec le profil Pharmacie)
const modal = document.getElementById('rp-contact-modal');
const card = document.getElementById('contact-form');
const openC = () => { modal.style.display = 'flex'; document.body.style.overflow = 'hidden'; requestAnimationFrame(() => { modal.style.opacity = 1; card.style.transform = 'none'; }); };
const closeC = () => { modal.style.opacity = 0; card.style.transform = 'translateY(16px) scale(.98)'; document.body.style.overflow = ''; setTimeout(() => { modal.style.display = 'none'; }, 250); };
document.getElementById('rp-contact-open')?.addEventListener('click', e => { e.preventDefault(); openC(); });
document.getElementById('rp-inscrire')?.addEventListener('click', e => {
  e.preventDefault();
  const pharmacie = document.querySelector('#rp-contact [name=profil][value=Pharmacie]');
  if (pharmacie) pharmacie.checked = true;
  openC();
});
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
