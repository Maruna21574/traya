(() => {
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const lang = root.lang === 'en' ? 'en' : 'sk';

  // mobilné menu
  const burger = document.querySelector('.burger');
  const nav = document.getElementById('nav');
  if (burger && nav) {
    const set = (open) => {
      nav.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open);
      document.body.style.overflow = open ? 'hidden' : '';
      document.querySelector('.site-header').classList.toggle('menu-open', open);
    };
    burger.addEventListener('click', () => set(!nav.classList.contains('open')));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
    matchMedia('(min-width:1181px)').addEventListener('change', (m) => { if (m.matches) set(false); });
  }

  // hlavička po scrolle
  const header = document.querySelector('.site-header');
  if (header) {
    const on = () => header.classList.toggle('scrolled', scrollY > 20);
    on(); addEventListener('scroll', on, { passive: true });
  }

  // zobrazenie prvkov pri scrolle
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    const io = new IntersectionObserver((es) => es.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { threshold: .1 });
    items.forEach((el, i) => { el.style.transitionDelay = (i % 3) * 70 + 'ms'; io.observe(el); });
  } else items.forEach((el) => el.classList.add('in'));

  // hero: 3D karusel sa jemne nakláňa podľa myši
  const ring = document.querySelector('.ring');
  if (ring && !reduce) {
    const tilt = ring.querySelector('.ring-tilt');
    addEventListener('pointermove', (e) => {
      const x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
      tilt.style.setProperty('--ry', (x * 26).toFixed(1) + 'deg');
      tilt.style.setProperty('--rx', (-6 - y * 8).toFixed(1) + 'deg');
    }, { passive: true });
  }

  // služby: otvorený panel
  const acc = document.querySelector('.svc-acc');
  if (acc) {
    const panels = [...acc.querySelectorAll('.svc-p')];
    const open = (p) => { panels.forEach((x) => x.classList.toggle('on', x === p)); };
    panels.forEach((p) => {
      p.addEventListener('mouseenter', () => open(p));
      p.addEventListener('focus', () => open(p));
    });
  }

  // galéria: zväčšenie obrázka
  document.addEventListener('click', (e) => {
    const a = e.target.closest('[data-lightbox]');
    if (!a) return;
    e.preventDefault();
    const lb = document.createElement('div');
    lb.className = 'lb'; lb.setAttribute('role', 'dialog');
    lb.innerHTML = '<button aria-label="' + (lang === 'en' ? 'Close' : 'Zavrieť') + '">✕</button><img alt="">';
    lb.querySelector('img').src = a.href;
    const close = () => { lb.remove(); document.removeEventListener('keydown', esc); };
    const esc = (k) => { if (k.key === 'Escape') close(); };
    lb.addEventListener('click', close);
    document.addEventListener('keydown', esc);
    document.body.appendChild(lb);
  });
})();
