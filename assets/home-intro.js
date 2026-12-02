(() => {
  const intro = document.querySelector('.chm-logo-intro');
  const svg = intro?.querySelector('svg');
  const navigationType = performance.getEntriesByType?.('navigation')[0]?.type;

  if (!svg || !window.matchMedia('(prefers-reduced-motion: no-preference)').matches) return;
  if (navigationType !== 'navigate' && navigationType !== 'reload') return;

  if (navigationType === 'navigate' && document.referrer) {
    const previousPage = new URL(document.referrer);
    const siteRoot = new URL('./', window.location.href);
    if (previousPage.origin === siteRoot.origin
        && previousPage.pathname.startsWith(siteRoot.pathname)) return;
  }

  const defs = svg.querySelector('defs');
  if (!defs) return;

  const traces = [
    ['toit', 'M358 271 566 187 744 323', 25, 60, 500],
    ['filet', 'M311 304 C456 271 658 308 784 369', 22, 370, 430],
    ['lettre-C', 'M310 316 276 352 C302 315 312 278 283 279 C249 278 211 316 195 352 C175 397 185 444 224 439 C250 437 279 412 300 392', 17, 520, 470],
    ['lettre-e-1', 'M311 399 C357 383 342 359 324 383 C308 398 291 433 319 429 C334 427 353 407 365 392', 15, 850, 210],
    ['lettre-l', 'M381 388 C406 370 451 321 453 288 C456 254 414 303 400 330 C380 367 360 420 376 431 C386 439 412 411 426 391', 19, 930, 295],
    ['lettre-e-2', 'M439 399 C483 382 469 359 450 383 C436 399 419 433 447 429 C462 427 479 408 490 392', 15, 1100, 210],
    ['lettre-b', 'M505 389 C542 362 574 319 585 285 C593 254 572 268 546 300 C520 332 496 383 502 414 C510 444 540 419 548 397 C556 377 532 373 540 387 C547 399 557 401 574 386', 19, 1200, 320],
    ['lettre-r', 'M566 395 C576 384 578 375 588 372 C563 389 597 379 585 397 C573 411 565 429 578 430 C595 433 612 407 624 391', 15, 1450, 220],
    ['lettre-i', 'M651 376 C645 394 628 421 630 429 C636 430 654 411 666 397', 13, 1560, 170],
    ['lettre-t', 'M693 341 C685 364 665 406 662 429 C679 423 698 402 709 391 M654 354 C642 375 674 371 710 361', 15, 1640, 215],
    ['lettre-y', 'M733 376 C717 390 702 432 718 429 C734 431 751 394 762 382 C753 409 738 467 717 503 C698 529 683 524 678 512', 16, 1720, 320],
  ];

  for (const [id, d, width, delay, duration] of traces) {
    const part = svg.querySelector('#' + id);
    if (!part) continue;

    const mask = document.createElementNS(svg.namespaceURI, 'mask');
    const line = document.createElementNS(svg.namespaceURI, 'path');

    mask.id = 'intro-mask-' + id;
    mask.setAttribute('maskUnits', 'userSpaceOnUse');
    mask.setAttribute('x', '156');
    mask.setAttribute('y', '153');
    mask.setAttribute('width', '652');
    mask.setAttribute('height', '398');

    line.setAttribute('d', d);
    line.setAttribute('pathLength', '1');
    line.setAttribute('fill', 'none');
    line.setAttribute('stroke', 'white');
    line.setAttribute('stroke-width', String(width));
    line.setAttribute('stroke-linecap', 'round');
    line.setAttribute('stroke-linejoin', 'round');
    line.classList.add('chm-logo-draw');
    line.style.setProperty('--delay', delay + 'ms');
    line.style.setProperty('--duration', duration + 'ms');

    mask.append(line);
    defs.append(mask);
    part.setAttribute('mask', 'url(#' + mask.id + ')');
  }

  const reveal = [
    ['fenetre-gauche', 390], ['fenetre-centrale', 455], ['fenetre-droite', 520],
    ['capitale-H', 1700], ['capitale-O', 1740], ['capitale-U', 1780],
    ['capitale-S', 1820], ['capitale-E', 1860],
  ];

  for (const [id, delay] of reveal) {
    const part = svg.querySelector('#' + id);
    if (!part) continue;
    part.classList.add('chm-logo-appear');
    part.style.setProperty('--delay', delay + 'ms');
  }

  const stopIntro = () => intro.classList.remove('is-playing');
  const stopOnOverlayAnimation = (event) => {
    if (event.target === intro) stopIntro();
  };

  intro.addEventListener('animationend', stopOnOverlayAnimation);
  intro.addEventListener('animationcancel', stopOnOverlayAnimation);
  window.addEventListener('pagehide', stopIntro, { once: true });
  window.addEventListener('popstate', stopIntro, { once: true });
  intro.classList.add('is-playing');
})();
