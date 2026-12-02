(() => {
  'use strict';

  const nav = document.querySelector('.nav[data-gooey-nav]');
  if (!nav) return;

  const links = [...nav.querySelectorAll('[data-nav-link], a.button')];
  const current = nav.querySelector('[aria-current="page"]');
  const layer = nav.querySelector('.nav-gooey-layer');
  const pill = layer.querySelector('.nav-gooey-pill');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const particleCount = 18;
  const spread = 48;
  const wobble = .25;
  const duration = 440;

  let active = null;
  let hovered = null;

  function positionPill() {
    if (!active || nav.clientWidth === 0) {
      nav.removeAttribute('data-gooey-ready');
      return;
    }

    pill.style.width = active.offsetWidth + 'px';
    pill.style.height = active.offsetHeight + 'px';
    pill.style.transform = 'translate(' + active.offsetLeft + 'px, ' + active.offsetTop + 'px)';
    if (!nav.hasAttribute('data-gooey-ready')) {
      void pill.offsetWidth;
      nav.setAttribute('data-gooey-ready', '');
    }
  }

  function splash(link) {
    if (!nav.hasAttribute('data-gooey-ready') || typeof pill.animate !== 'function') return;

    const batch = document.createDocumentFragment();
    const particles = [];
    const centerX = link.offsetLeft + link.offsetWidth / 2;
    const centerY = link.offsetTop + link.offsetHeight / 2;

    for (let i = 0; i < particleCount; i++) {
      const angle = i * Math.PI * 2 / particleCount;
      const x = Math.cos(angle) * spread;
      const y = Math.sin(angle) * spread;
      const dot = document.createElement('span');

      dot.className = 'nav-gooey-dot';
      dot.style.left = (centerX + x * .38) + 'px';
      dot.style.top = (centerY + y * .38) + 'px';
      batch.append(dot);
      particles.push({ dot, x, y });
    }

    layer.append(batch);

    for (const { dot, x, y } of particles) {
      const animation = dot.animate([
        { transform: 'translate(-50%, -50%) scale(.5)', opacity: 0 },
        {
          transform: 'translate(calc(-50% + ' + x + 'px), calc(-50% + ' + y + 'px)) scale(1)',
          opacity: 1,
          offset: .52,
        },
        {
          transform: 'translate(calc(-50% + ' + x * wobble + 'px), calc(-50% + ' + y * wobble + 'px)) scale(0)',
          opacity: 0,
        },
      ], { duration, easing: 'cubic-bezier(.22,.65,.35,1)' });

      animation.finished.then(() => dot.remove(), () => dot.remove());
    }
  }
  function followLink(animate = false) {
    const next = hovered ?? nav.querySelector('a:focus-visible') ?? current;
    if (next === active) return;

    active?.removeAttribute('data-gooey-target');
    active = next;
    active?.setAttribute('data-gooey-target', '');
    positionPill();

    if (!active || !animate || reducedMotion.matches
        || !nav.hasAttribute('data-gooey-ready')) return;

    pill.animate?.([
      { scale: '1' },
      { scale: '1.065 .96', offset: .5 },
      { scale: '1' },
    ], { duration, easing: 'ease-out' });

    splash(active);
  }

  for (const link of links) {
    link.addEventListener('pointerenter', (event) => {
      if (event.pointerType === 'touch') return;

      hovered = link;
      followLink(true);
    });
  }

  nav.addEventListener('pointerleave', () => {
    hovered = null;
    followLink();
  });

  nav.addEventListener('focusin', () => followLink(true));
  nav.addEventListener('focusout', () => queueMicrotask(followLink));

  window.addEventListener('resize', positionPill);
  if ('ResizeObserver' in window) new ResizeObserver(positionPill).observe(nav);
  document.fonts?.ready.then(positionPill);
  followLink();
})();