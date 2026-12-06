(() => {
  'use strict';

  const footer = document.querySelector('[data-solar-footer]');
  if (!footer) return;

  const signature = footer.querySelector('.shop-footer-signature');
  const glow = footer.querySelector('.shop-footer-glow');
  const canvas = footer.querySelector('canvas');
  const context = canvas.getContext('2d');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const touchOnly = matchMedia('(hover: none), (pointer: coarse)');
  const starSource = Array.from({ length: 160 }, (_, index) => ({
    id: index,
    x: Math.random(), y: Math.random(), radius: .4 + Math.random(),
    period: 2000 + Math.random() * 4000, phase: Math.random() * Math.PI * 2,
    bright: index % 10 === 0,
  }));
  const pattern = [[-.07,.55],[.11,.4],[.31,.58],[.47,.27],[.63,.42],[.84,.17],[.91,.54],[.67,.75],[.42,.90]];
  let stars = [];
  let constellation = [];
  let outline;
  let width = 0;
  let height = 0;
  let visible = false;
  let active = false;
  let written = false;
  let frame = 0;
  let previous = null;
  let elapsed = 0;
  let pointer = null;
  let cursor = null;
  let hovering = false;
  let glowAlpha = 0;
  let automatic = {};

  const distance = (a, b) => (a.x - b.x) ** 2 + (a.y - b.y) ** 2;

  function starAlpha(star, animated) {
    if (!animated) return star.bright ? .9 : .58;
    const pulse = (1 + Math.sin(elapsed * 2 * Math.PI / star.period + star.phase)) / 2;
    return .15 + pulse * (star.bright ? .75 : .6);
  }

  function dot(x, y, radius, alpha) {
    context.globalAlpha = alpha;
    context.beginPath();
    context.arc(x, y, radius, 0, Math.PI * 2);
    context.fill();
  }

  function connections(x, y, radius, strength) {
    const limit = radius ** 2;
    const nearby = new Map();
    for (const star of stars) {
      const squared = distance(star, { x, y });
      if (squared < limit) nearby.set(star.id, 1 - Math.sqrt(squared) / radius);
    }
    const edges = new Set();
    for (const [id, weight] of nearby) {
      const star = stars[id];
      let count = 0;
      for (const neighbor of star.neighbors) {
        const otherWeight = nearby.get(neighbor.id);
        if (otherWeight === undefined) continue;
        const edge = Math.min(id, neighbor.id) * 160 + Math.max(id, neighbor.id);
        if (!edges.has(edge)) {
          edges.add(edge);
          context.globalAlpha = (weight + otherWeight) * .125 * strength;
          context.beginPath();
          context.moveTo(star.x, star.y);
          context.lineTo(neighbor.x, neighbor.y);
          context.stroke();
        }
        if (++count === 3) break;
      }
    }
  }

  function paint(animated, now = 0) {
    if (!context || !width || !height) return;
    context.clearRect(0, 0, width, height);
    context.fillStyle = '#edf5ff';
    context.strokeStyle = '#edf5ff';
    context.lineWidth = 1;
    const fade = reduced.matches ? 1 : Math.min(1, elapsed / 1200);
    context.globalAlpha = fade * .16;
    if (outline) context.stroke(outline);
    for (const star of constellation) dot(star.x, star.y, 1.4, starAlpha(star, animated) * fade);
    for (const star of stars) dot(star.x, star.y, star.radius, starAlpha(star, animated));
    if (!animated) return;

    const idle = pointer ? now - pointer.time : Infinity;
    if (cursor && idle < 1100) {
      connections(cursor.x, cursor.y, 180, 1 - idle / 1100);
    } else if (touchOnly.matches && idle > 6000) {
      const turn = Math.floor(elapsed / 6000);
      const phase = elapsed % 6000;
      if (turn && phase < 3800) {
        if (automatic.turn !== turn) {
          automatic = { turn, x: width * (.2 + Math.random() * .6), y: height * (.22 + Math.random() * .5) };
        }
        connections(automatic.x, automatic.y, 122, Math.sin(phase / 3800 * Math.PI) * .85);
      }
    }
  }

  function resize() {
    if (!context) return;
    width = canvas.clientWidth;
    height = canvas.clientHeight;
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    stars = starSource.slice(0, width < 820 ? 70 : 160).map((star) => ({
      ...star, x: star.x * width, y: star.y * height,
    }));
    for (const star of stars) {
      star.neighbors = stars.filter((other) => other !== star)
        .sort((first, second) => distance(star, first) - distance(star, second));
    }
    const size = Math.min(450, width * .52);
    constellation = pattern.map(([x, y], index) => ({
      ...starSource[index], x: size * x, y: height - size * .8 + size * .62 * y, bright: true,
    }));
    outline = new Path2D();
    constellation.forEach(({ x, y }, index) => (index ? outline.lineTo(x, y) : outline.moveTo(x, y)));
    outline.lineTo(constellation[2].x, constellation[2].y);
    paint(false);
  }

  function animate(now) {
    const delta = previous === null ? 16.7 : Math.min(now - previous, 100);
    previous = now;
    elapsed += delta;
    const lerp = 1 - .92 ** (delta / 16.7);
    if (pointer && cursor) {
      cursor.x += (pointer.x - cursor.x) * lerp;
      cursor.y += (pointer.y - cursor.y) * lerp;
      const target = hovering ? 1 : 0;
      glowAlpha += (target - glowAlpha) * lerp;
      if (glowAlpha > .002 || glow.style.opacity !== '0') {
        glow.style.transform = `translate3d(${cursor.x}px, ${cursor.y}px, 0)`;
        glow.style.opacity = glowAlpha > .002 ? glowAlpha.toFixed(3) : '0';
      }
    }
    paint(true, now);
    frame = requestAnimationFrame(animate);
  }

  function updateActivity() {
    active = visible && !document.hidden && !reduced.matches;
    footer.classList.toggle('is-footer-active', active);
    if (active) {
      if (context && !frame) frame = requestAnimationFrame(animate);
    } else {
      cancelAnimationFrame(frame);
      frame = 0;
      previous = null;
      pointer = cursor = null;
      glowAlpha = 0;
      hovering = false;
      glow.style.opacity = '0';
      signature.style.removeProperty('--solar-pen-scale');
      if (visible || reduced.matches) paint(false);
    }
  }

  function move(clientX, clientY, hover) {
    if (!active) return;
    const bounds = footer.getBoundingClientRect();
    pointer = { x: clientX - bounds.left, y: clientY - bounds.top, time: performance.now() };
    cursor ??= { x: pointer.x, y: pointer.y };
    hovering = hover;
    if (!hover) return;
    const name = signature.getBoundingClientRect();
    const dx = Math.max(name.left - clientX, 0, clientX - name.right);
    const dy = Math.max(name.top - clientY, 0, clientY - name.bottom);
    signature.style.setProperty('--solar-pen-scale', dx * dx + dy * dy < 250 ** 2 ? '1.6' : '1');
  }

  resize();
  if ('ResizeObserver' in window) new ResizeObserver(resize).observe(footer);
  else window.addEventListener('resize', resize);
  if (!('IntersectionObserver' in window)) return;

  footer.classList.toggle('has-footer-angle', typeof CSS.registerProperty === 'function');
  const signatureObserver = new IntersectionObserver(([entry]) => {
    if (entry.intersectionRatio >= .35) reveal(true);
  }, { threshold: .35 });

  function reveal(animateSignature) {
    if (written) return;
    written = true;
    signatureObserver.disconnect();
    footer.classList.remove('is-awaiting-signature');
    if (animateSignature) footer.classList.add('is-writing-signature');
  }

  if (reduced.matches) reveal(false);
  else {
    footer.classList.add('is-awaiting-signature');
    signatureObserver.observe(signature);
  }

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    updateActivity();
  }).observe(footer);

  document.addEventListener('visibilitychange', updateActivity);
  reduced.addEventListener('change', () => {
    if (reduced.matches) {
      reveal(false);
      footer.classList.remove('is-writing-signature');
    }
    updateActivity();
  });
  footer.addEventListener('focusin', () => {
    reveal(false);
    footer.classList.remove('is-writing-signature');
  });
  footer.addEventListener('pointermove', (event) => {
    if (event.pointerType === 'mouse' || event.pointerType === 'pen') move(event.clientX, event.clientY, true);
  });
  footer.addEventListener('pointerleave', () => {
    hovering = false;
    signature.style.removeProperty('--solar-pen-scale');
  });
  footer.addEventListener('touchmove', ({ touches }) => {
    if (touches[0]) move(touches[0].clientX, touches[0].clientY, false);
  }, { passive: true });
})();
