(() => {
  'use strict';

  const root = document.documentElement;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const header = document.querySelector('.site-header');
  const onMediaChange = (query, listener) => {
    if (typeof query.addEventListener === 'function') query.addEventListener('change', listener);
    else query.addListener(listener);
  };


  const menuButton = header.querySelector('.menu-toggle');
  const menu = document.querySelector('#navigation-mobile');
  if (typeof menu.showModal === 'function') {
    const desktop = window.matchMedia('(min-width: 1280px)');
    menuButton.addEventListener('click', () => {
      menu.showModal();
      menuButton.setAttribute('aria-expanded', 'true');
    });
    menu.querySelector('[data-close-menu]').addEventListener('click', () => menu.close());
    menu.addEventListener('close', () => menuButton.setAttribute('aria-expanded', 'false'));
    menu.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        menu.close();
        if (link.getAttribute('href').startsWith('#')) {
          const target = document.getElementById(link.hash.slice(1));
          if (target) {
            target.setAttribute('tabindex', '-1');
            window.requestAnimationFrame(() => target.focus({ preventScroll: true }));
          }
        }
      });
    });
    onMediaChange(desktop, () => {
      if (desktop.matches && menu.open) {
        menu.close();
        header.querySelector('.nav a').focus({ preventScroll: true });
      }
    });
    root.dataset.menuReady = '';
  }

  const agencyText = document.querySelectorAll('[data-agency-scroll] > p');

  if (agencyText.length) {
    const groups = Array.from(agencyText, (element) => {
      const words = [];
      const fragment = document.createDocumentFragment();

      for (const part of element.textContent.trim().split(/(\s+)/u)) {
        if (/^\s+$/u.test(part)) {
          fragment.append(part);
          continue;
        }

        const word = document.createElement('span');
        word.className = 'agency-word';
        word.textContent = part;
        words.push(word);
        fragment.append(word);
      }

      element.replaceChildren(fragment);
      return { element, words };
    });

    let frame = null;

    const updateAgencyText = () => {
      frame = null;
      if (reducedMotion.matches) return;

      const viewport = window.innerHeight;

      for (const { element, words } of groups) {
        const { top, height } = element.getBoundingClientRect();
        const distance = Math.min(viewport * .5, Math.max(110, height));
        const progress = Math.max(0, Math.min(1, (viewport * .88 - top) / distance));
        const revealed = Math.round(progress * words.length);

        words.forEach((word, index) => {
          word.classList.toggle('is-revealed', index < revealed);
        });
      }
    };

    const scheduleAgencyText = () => {
      if (frame === null && !reducedMotion.matches) {
        frame = window.requestAnimationFrame(updateAgencyText);
      }
    };

    window.addEventListener('scroll', scheduleAgencyText, { passive: true });
    window.addEventListener('resize', scheduleAgencyText);
    onMediaChange(reducedMotion, scheduleAgencyText);
    scheduleAgencyText();
  }

    const proximityTitle = document.querySelector('[data-agency-proximity]');

  if (proximityTitle && 'IntersectionObserver' in window) {
    const section = proximityTitle.closest('.about');
    const text = proximityTitle.textContent.trim();
    const accessible = document.createElement('span');
    const visual = document.createElement('span');
    const letters = [];
    const segmenter = typeof Intl.Segmenter === 'function'
      ? new Intl.Segmenter('fr', { granularity: 'grapheme' })
      : null;

    accessible.className = 'sr-only';
    accessible.textContent = text;
    visual.setAttribute('aria-hidden', 'true');

    for (const word of text.split(/(\s+)/u)) {
      if (/^\s+$/u.test(word)) {
        visual.append(word);
        continue;
      }

      const wordSpan = document.createElement('span');
      wordSpan.className = 'agency-proximity-word';

      const characters = segmenter
        ? Array.from(segmenter.segment(word), ({ segment }) => segment)
        : Array.from(word);

      for (const character of characters) {
        const box = document.createElement('span');
        const glyph = document.createElement('span');

        box.className = 'agency-proximity-letter';
        box.dataset.letter = character;
        glyph.textContent = character;

        box.append(glyph);
        wordSpan.append(box);
        letters.push({ box, glyph, value: 0 });
      }

      visual.append(wordSpan);
    }

    proximityTitle.replaceChildren(accessible, visual);

    let pointer = null;
    let centers = null;
    let visible = false;
    let frame = 0;
    let lastTime = 0;

    function renderProximity(now) {
      frame = 0;
      if (!visible || reducedMotion.matches) return;

      const elapsed = lastTime ? Math.min(now - lastTime, 100) : 16.7;

      if (!pointer && lastTime && elapsed < 32) {
        scheduleProximity();
        return;
      }

      lastTime = now;
      const smoothing = 1 - (1 - .15) ** (elapsed / 16.7);

      if (pointer && !centers) {
        centers = letters.map(({ box }) => {
          const rect = box.getBoundingClientRect();
          return [rect.left + rect.width / 2, rect.top + rect.height / 2];
        });
      }

      letters.forEach((letter, index) => {
        let target = .16 * (.5 + .5 * Math.sin(now / 340 - index * .25));

        if (pointer) {
          const [x, y] = centers[index];
          const distance = Math.hypot(pointer.x - x, pointer.y - y);
          const strength = Math.max(0, 1 - distance / 220);
          target = strength * strength * (3 - 2 * strength);
        }

        letter.value += (target - letter.value) * smoothing;
        letter.glyph.style.setProperty('--proximity', letter.value.toFixed(3));
      });

      scheduleProximity();
    }

    function scheduleProximity() {
      if (!frame && visible && !reducedMotion.matches) {
        frame = window.requestAnimationFrame(renderProximity);
      }
    }

    const invalidateCenters = () => { centers = null; };

    section.addEventListener('pointermove', (event) => {
      if (event.pointerType !== 'touch') {
        pointer = { x: event.clientX, y: event.clientY };
      }
    });

    section.addEventListener('pointerleave', () => { pointer = null; });
    window.addEventListener('scroll', invalidateCenters, { passive: true });
    window.addEventListener('resize', invalidateCenters);
    document.fonts?.ready.then(invalidateCenters);
    onMediaChange(reducedMotion, scheduleProximity);

    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      scheduleProximity();
    }).observe(proximityTitle);
  }

    const serviceFolder = document.querySelector('[data-service-folder]');

  if (serviceFolder) {
    const art = serviceFolder.querySelector('.service-folder__art');
    const files = [...serviceFolder.querySelectorAll('[data-folder-file]')];
    const details = serviceFolder.querySelector('.service-folder__details');
    const cards = [...details.querySelectorAll('.service-folder__card')];
    const canHover = window.matchMedia('(hover: hover)');
    const project = document.querySelector('#project');

    function showService(file) {
      const panelId = file.getAttribute('aria-controls');

      files.forEach((item) => {
        item.setAttribute('aria-pressed', String(item === file));
      });

      cards.forEach((card) => {
        card.hidden = card.id !== panelId;
      });
    }

    for (const file of files) {
      file.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse' && !details.contains(document.activeElement)) {
          showService(file);
        }
      });

      file.addEventListener('click', (event) => {
        showService(file);

        if (event.pointerType === 'touch' || !canHover.matches) {
          art.setAttribute('data-folder-open', '');
        }
      });
    }

    serviceFolder.querySelectorAll('[data-project]').forEach((link) => {
      link.addEventListener('click', () => {
        if (!project) return;

        project.value = link.dataset.project;
        project.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });

    if (files.length) {
      showService(files[0]);
      art.hidden = false;
    }
  }

    document.querySelectorAll('.values-grid .value-card').forEach((card) => {
    card.addEventListener('pointermove', (event) => {
      if (reducedMotion.matches || event.pointerType === 'touch') return;

      const bounds = card.getBoundingClientRect();
      card.style.setProperty('--value-x', (event.clientX - bounds.left) + 'px');
      card.style.setProperty('--value-y', (event.clientY - bounds.top) + 'px');
    });

    card.addEventListener('pointerleave', () => {
      card.style.removeProperty('--value-x');
      card.style.removeProperty('--value-y');
    });
  });

  document.querySelectorAll('.faq details').forEach((detail) => {
    const summary = detail.querySelector('summary');
    const sync = () => summary.setAttribute('aria-expanded', String(detail.open));
    detail.addEventListener('toggle', sync);
    sync();
  });

  if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const reveal = new IntersectionObserver((entries) => {
      entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        target.classList.remove('will-reveal');
        reveal.unobserve(target);
      });
    }, { rootMargin: '0px 0px -32px 0px' });

    const fadeTargets = document.querySelectorAll(
      '#contenu :is([data-reveal], .section-heading, .faq details, .contact-intro, .contact-form)'
    );

    fadeTargets.forEach((element) => {
      element.classList.add('page-fade');

      if (element.getBoundingClientRect().top > window.innerHeight - 32) {
        element.classList.add('will-reveal');
        reveal.observe(element);
      }
    });

    const numberFormat = new Intl.NumberFormat('fr-FR');
    const counters = new IntersectionObserver((entries) => {
      entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        counters.unobserve(target);
        const total = Number(target.dataset.count);
        const start = performance.now();
        const draw = (now) => {
          const progress = reducedMotion.matches ? 1 : Math.min(1, (now - start) / 650);
          target.textContent = numberFormat.format(Math.round(total * (1 - (1 - progress) ** 3)));
          if (progress < 1) window.requestAnimationFrame(draw);
        };
        window.requestAnimationFrame(draw);
      });
    }, { threshold: 0.45 });

    document.querySelectorAll('[data-count]').forEach((counter) => counters.observe(counter));
  }

  function keyNavigation(element, move) {
    element.addEventListener('keydown', (event) => {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      move(event.key === 'ArrowLeft' ? -1 : 1);
    });
  }

  const carousel = document.querySelector('[data-carousel]');
  if (carousel) {
    const slides = Array.from(carousel.querySelectorAll('[data-slide]'));
    const controls = carousel.querySelector('[data-carousel-controls]');
    const position = carousel.querySelector('[data-carousel-position]');
    let slideIndex = 0;
    const move = (direction) => {
      slideIndex = (slideIndex + direction + slides.length) % slides.length;
      slides.forEach((slide, index) => { slide.hidden = index !== slideIndex; });
      position.textContent = (slideIndex + 1) + ' / ' + slides.length;
    };
    if (slides.length > 1) {
      carousel.querySelector('[data-previous]').addEventListener('click', () => move(-1));
      carousel.querySelector('[data-next]').addEventListener('click', () => move(1));
      keyNavigation(controls, move);
      move(0);
      controls.hidden = false;
    }
  }


     const workSwap = document.querySelector('[data-work-swap]');
  const swapCards = [...(workSwap?.querySelectorAll('[data-swap-card]') ?? [])];

  if (swapCards.length > 1) {
    const deck = workSwap.querySelector('[data-swap-deck]');
    const hint = workSwap.querySelector('#work-swap-help');
    const status = workSwap.querySelector('[data-swap-status]');
    let active = 0;
    let busy = false;
    let drag = null;
    let suppressClick = false;

    function renderSwap() {
      swapCards.forEach((card, index) => {
        const depth = (index - active + swapCards.length) % swapCards.length;
        card.style.setProperty('--swap-depth', Math.min(depth, 3));
        card.toggleAttribute('inert', depth > 0);
        card.toggleAttribute('data-swap-active', depth === 0);

        if (depth > 0) {
          card.setAttribute('aria-hidden', 'true');
        } else {
          card.removeAttribute('aria-hidden');
        }
      });
    }

    async function moveSwap(direction, offset = 0) {
      if (busy || drag) return;

      busy = true;
      const front = swapCards[active];

      if (front.contains(document.activeElement)) {
        deck.focus({ preventScroll: true });
      }

      let exit;

      if (!reducedMotion.matches && typeof front.animate === 'function') {
        exit = front.animate(
          [
            { transform: `translateX(${offset}px)`, opacity: 1 },
            {
              transform: `translate(${direction * -20}%, 35%) rotate(${direction * -5}deg) scale(.96)`,
              opacity: 0,
            },
          ],
          { duration: 350, easing: 'ease-in', fill: 'forwards' },
        );
        await exit.finished.catch(() => {});
      }

      active = (active + direction + swapCards.length) % swapCards.length;
      renderSwap();
      exit?.cancel();

      const title = swapCards[active].querySelector('h3').textContent.trim();
      status.textContent = `Carte ${active + 1} sur ${swapCards.length} · ${title}`;
      busy = false;
    }

    function clearDrag() {
      drag = null;
      deck.removeAttribute('data-swap-dragging');
      deck.style.removeProperty('--swap-drag');
    }

    deck.addEventListener('pointerdown', (event) => {
      if (!event.isPrimary || event.button !== 0) return;
      suppressClick = false;
      if (busy) return;

      drag = {
        id: event.pointerId,
        x: event.clientX,
        y: event.clientY,
        offset: 0,
      };

      event.target.setPointerCapture(event.pointerId);
    });

    deck.addEventListener('pointermove', (event) => {
      if (drag?.id !== event.pointerId) return;

      const x = event.clientX - drag.x;
      const y = event.clientY - drag.y;

      if (!suppressClick && (Math.abs(x) < 8 || Math.abs(x) <= Math.abs(y))) {
        return;
      }

      suppressClick = true;
      deck.setAttribute('data-swap-dragging', '');

      if (!reducedMotion.matches) {
        drag.offset = Math.max(-72, Math.min(72, x * .4));
        deck.style.setProperty('--swap-drag', `${drag.offset}px`);
      }
    });

    deck.addEventListener('pointerup', (event) => {
      if (drag?.id !== event.pointerId) return;

      const x = event.clientX - drag.x;
      const y = event.clientY - drag.y;
      const { offset } = drag;
      clearDrag();

      if (Math.abs(x) >= 50 && Math.abs(x) > 1.5 * Math.abs(y)) {
        suppressClick = true;
        moveSwap(x < 0 ? 1 : -1, offset);
      }
    });

    ['pointercancel', 'lostpointercapture'].forEach((type) => {
      deck.addEventListener(type, (event) => {
        if (drag?.id === event.pointerId) clearDrag();
      });
    });

    deck.addEventListener('dragstart', (event) => event.preventDefault());

    deck.addEventListener('click', (event) => {
      if (suppressClick && event.detail > 0) event.preventDefault();
    }, true);

    keyNavigation(deck, moveSwap);
    renderSwap();
    deck.setAttribute('data-swap-ready', '');
    deck.setAttribute('role', 'group');
    deck.setAttribute('aria-label', 'Cartes des réalisations');
    deck.setAttribute('aria-describedby', hint.id);
    deck.tabIndex = 0;
    hint.hidden = false;
  }

  const gallery = document.querySelector('[data-gallery]');
  if (gallery) {
    const dialog = gallery.querySelector('.lightbox');
    if (typeof dialog.showModal === 'function') {
      const items = Array.from(gallery.querySelectorAll('[data-gallery-item]'));
      const image = dialog.querySelector('.lightbox-image');
      const caption = dialog.querySelector('[data-gallery-caption]');
      const position = dialog.querySelector('[data-gallery-position]');
      let imageIndex = 0;

      const showImage = (index) => {
        imageIndex = (index + items.length) % items.length;
        const item = items[imageIndex];
        image.alt = item.querySelector('img').alt;
        image.src = item.href;
        caption.textContent = item.dataset.caption;
        position.textContent = (imageIndex + 1) + ' / ' + items.length;
      };

      items.forEach((item, index) => {
        item.addEventListener('click', (event) => {
          if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
          event.preventDefault();
          showImage(index);
          dialog.showModal();
        });
      });
      dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
      dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
      });
      if (items.length > 1) {
        const move = (direction) => showImage(imageIndex + direction);
        dialog.querySelector('[data-gallery-previous]').addEventListener('click', () => move(-1));
        dialog.querySelector('[data-gallery-next]').addEventListener('click', () => move(1));
        keyNavigation(dialog, move);
      }
    }
  }

  const form = document.querySelector('#contact-form');
  if (form) {
    const prefill = JSON.parse(form.dataset.prefill);
    const fields = ['name', 'phone', 'project', 'message'].map((name) => form.elements.namedItem(name));
    const submit = form.querySelector('[type="submit"]');
    const isValidPhone = (value) => {
      if (!/^\+?[\d\s().-]+$/.test(value)) return false;
      const digits = value.replace(/\D/g, '');
      const number = digits.startsWith('00') && !value.startsWith('+') ? digits.slice(2) : digits;
      return /^\d{8,15}$/.test(number) && (!value.startsWith('+') || !number.startsWith('0'));
    };

    const validators = {
      name: (value) => (value.match(/\p{L}/gu) || []).length >= 2
        && /^[\p{L}\p{M}\p{Zs}\p{Pd}.'’·]+$/u.test(value),
      phone: isValidPhone,
      project: (value) => value !== '',
      message: (value) => value.length > 0,
    };

    const validate = (field) => {
      const valid = field.validity.valid && validators[field.name](field.value.trim());
      document.getElementById(field.id + '-error').hidden = valid;
      field.setAttribute('aria-invalid', String(!valid));
      return valid;
    };

    fields.forEach((field) => {
      field.addEventListener('input', () => {
        if (field.getAttribute('aria-invalid') === 'true') validate(field);
      });
      field.addEventListener('change', () => {
        if (field.getAttribute('aria-invalid') === 'true') validate(field);
      });
    });

        const steps = [...form.querySelectorAll('[data-contact-step]')];
    const progress = form.querySelector('[data-contact-progress]');
    const markers = [...progress.querySelectorAll('li')];
    const back = form.querySelector('[data-contact-back]');
    const next = form.querySelector('[data-contact-next]');
    const finish = form.querySelector('[data-contact-finish]');
    const lastStep = steps.length - 1;
    let currentStep = 0;

    function fieldValue(field) {
      return field.name === 'project'
        ? field.selectedOptions[0]?.textContent.trim() ?? ''
        : field.value.trim();
    }

    function showStep(index, moveFocus = true) {
      form.style.setProperty('--contact-step-shift', index < currentStep ? '-12px' : '12px');
      currentStep = index;

      steps.forEach((step, number) => {
        step.hidden = number !== index;
        markers[number].toggleAttribute('data-complete', number < index);

        if (number === index) {
          markers[number].setAttribute('aria-current', 'step');
        } else {
          markers[number].removeAttribute('aria-current');
        }
      });

      const reviewing = index === lastStep;
      back.hidden = index === 0;
      next.hidden = reviewing;
      finish.hidden = !reviewing;

      if (reviewing) {
        fields.forEach((field) => {
          form.querySelector(`[data-contact-value="${field.name}"]`).textContent = fieldValue(field);
        });
      }

      if (moveFocus) steps[index].querySelector('h3').focus();
    }

    back.addEventListener('click', () => showStep(currentStep - 1));

    document.querySelectorAll('[data-service-folder] [data-project]').forEach((link) => {
      link.addEventListener('click', () => showStep(0, false));
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();

      const reviewing = currentStep === lastStep;
      const relevantFields = reviewing
        ? fields
        : fields.filter((field) => steps[currentStep].contains(field));
      const invalid = relevantFields.filter((field) => !validate(field));

      if (invalid.length) {
        const firstInvalid = invalid[0];

        if (reviewing) {
          showStep(steps.findIndex((step) => step.contains(firstInvalid)), false);
        }

        firstInvalid.focus();
        return;
      }

      if (!reviewing) {
        showStep(currentStep + 1);
        return;
      }

      const [name, phone, project, message] = fields.map(fieldValue);
      const lines = [
        prefill.greeting,
        '',
        prefill.intro,
        '',
        prefill.name + ' : ' + name,
        prefill.phone + ' : ' + phone,
        prefill.project + ' : ' + project,
        '',
        prefill.message + ' :',
        message,
      ];

      const url = new URL(form.dataset.whatsapp);
      url.searchParams.set('text', lines.join('\n'));
      window.open(url.href, '_blank', 'noopener,noreferrer');
    });

    form.noValidate = true;
    submit.disabled = false;
    progress.hidden = false;
    form.querySelector('[data-contact-actions]').hidden = false;
    showStep(0, false);
  }
})();

  const newsletter = document.querySelector('[data-newsletter-draft]');

  if (newsletter) {
    const email = newsletter.elements.namedItem('email');

    newsletter.addEventListener('submit', (event) => {
      event.preventDefault();

      const message = 'Bonjour, je souhaite recevoir les nouvelles de Celebrity House Mali à cette adresse : '
        + email.value.trim();

      window.location.href = newsletter.dataset.newsletterDraft
        + '&body=' + encodeURIComponent(message);
    });

    document.querySelector('[data-newsletter-fallback]').hidden = true;
    newsletter.hidden = false;
  }