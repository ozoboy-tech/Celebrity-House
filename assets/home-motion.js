(() => {
  'use strict';

  const root = document.documentElement;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const hash = window.location.hash;

  if (reducedMotion.matches || (hash && hash !== '#accueil')
      || !('inert' in HTMLElement.prototype)
      || !window.CSS?.supports('clip-path', 'inset(0 round 1px)')) return;

  root.setAttribute('data-home-opening', '');

  document.addEventListener('DOMContentLoaded', () => {
    const hero = document.querySelector('#accueil');
    const stage = hero?.querySelector('.hero-stage');
    const photo = stage?.querySelector('.hero-photo');
    const copy = stage?.querySelector('.hero-copy');
    const title = copy?.querySelector('h1');
    const continueButton = stage?.querySelector('.opening-continue');
    const header = document.querySelector('.site-header');
    const veil = document.querySelector('.home-opening-veil');

    if (!hero || !stage || !photo || !copy || !title || !continueButton || !header
        || reducedMotion.matches || getComputedStyle(stage).position !== 'sticky'
        || (photo.complete && photo.naturalWidth === 0)) {
      root.removeAttribute('data-home-opening');
      return;
    }

    const clamp = (value) => Math.max(0, Math.min(1, value));

    const ease = (value) => {
      const progress = clamp(value);
      return progress * progress * (3 - 2 * progress);
    };

    const travel = () => Math.max(1, hero.offsetHeight - stage.offsetHeight);

    let frame = 0;
    let opened = false;

    copy.inert = true;
    header.inert = true;
    continueButton.hidden = false;

    const focusTitle = () => {
      title.tabIndex = -1;
      title.focus({ preventScroll: true });
    };

    function stopTracking() {
      if (frame !== 0) {
        window.cancelAnimationFrame(frame);
        frame = 0;
      }

      window.removeEventListener('scroll', schedule);
      window.removeEventListener('resize', schedule);
      window.removeEventListener('pageshow', schedule);
    }

    function finishOpening(focusHeading = document.activeElement === continueButton) {
      if (opened) return;

      const scrollTop = Math.max(0, window.scrollY - travel());
      opened = true;
      stopTracking();

      hero.style.setProperty('--opening-closed', '0');
      hero.style.setProperty('--opening-copy', '1');
      copy.inert = false;
      header.inert = false;
      root.setAttribute('data-home-ready', '');
      root.setAttribute('data-home-locked', '');
      veil?.setAttribute('hidden', '');
      continueButton.hidden = true;

      window.scrollTo({ top: scrollTop, behavior: 'instant' });
      if (focusHeading) focusTitle();
    }

    function update() {
      frame = 0;
      const progress = clamp(-hero.getBoundingClientRect().top / travel());

      if (progress >= .94) {
        finishOpening();
        return;
      }

      const frameProgress = ease(progress / .72);
      const textProgress = ease((progress - .70) / .24);
      const hintOpacity = 1 - .8 * ease(progress / .46);

      hero.style.setProperty('--opening-closed', String(1 - frameProgress));
      hero.style.setProperty('--opening-copy', String(textProgress));
      hero.style.setProperty('--opening-hint', String(hintOpacity));
    }

    function schedule() {
      if (frame === 0) frame = window.requestAnimationFrame(update);
    }

    function jumpToContent() {
      finishOpening(true);
    }

    function disableOpening() {
      stopTracking();

      root.removeAttribute('data-home-opening');
      root.removeAttribute('data-home-ready');
      root.removeAttribute('data-home-locked');
      copy.inert = false;
      header.inert = false;
      if (document.activeElement === continueButton) focusTitle();
      continueButton.hidden = true;

      reducedMotion.removeEventListener('change', motionChanged);
      continueButton.removeEventListener('click', jumpToContent);
      photo.removeEventListener('error', disableOpening);
    }

    function motionChanged(event) {
      if (event.matches) disableOpening();
    }

    continueButton.addEventListener('click', jumpToContent);
    photo.addEventListener('error', disableOpening, { once: true });
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    window.addEventListener('pageshow', schedule);
    reducedMotion.addEventListener('change', motionChanged);
    update();
  }, { once: true });
})();
