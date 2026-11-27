(() => {
  'use strict';

  const root = document.documentElement;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const header = document.querySelector('.site-header');
  const onMediaChange = (query, listener) => {
    if (typeof query.addEventListener === 'function') query.addEventListener('change', listener);
    else query.addListener(listener);
  };

  const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  const menuButton = header.querySelector('.menu-toggle');
  const menu = document.querySelector('#navigation-mobile');
  if (typeof menu.showModal === 'function') {
    const desktop = window.matchMedia('(min-width: 1120px)');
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

  const marquee = document.querySelector('.marquee');
  if (marquee) {
    const toggle = marquee.querySelector('.marquee-toggle');
    const syncMotion = () => {
      marquee.toggleAttribute('data-motion', !reducedMotion.matches);
      toggle.hidden = reducedMotion.matches;
    };
    toggle.addEventListener('click', () => {
      const isPaused = marquee.toggleAttribute('data-paused');
      toggle.textContent = isPaused ? toggle.dataset.playText : toggle.dataset.pauseText;
      toggle.setAttribute('aria-label', isPaused ? toggle.dataset.playLabel : toggle.dataset.pauseLabel);
    });
    onMediaChange(reducedMotion, syncMotion);
    syncMotion();
  }

  const services = document.querySelector('.services-layout');
  if (services) {
    const rows = Array.from(services.querySelectorAll('[data-service]'));
    const images = Array.from(services.querySelectorAll('[data-service-image]'));
    const showPreview = (key) => {
      rows.forEach((row) => row.toggleAttribute('data-current', row.dataset.service === key));
      images.forEach((image) => { image.hidden = image.dataset.serviceImage !== key; });
    };

    rows.forEach((row) => {
      const link = row.querySelector('[data-project]');
      row.addEventListener('pointerenter', () => showPreview(row.dataset.service));
      row.addEventListener('focusin', () => showPreview(row.dataset.service));
      link.addEventListener('click', () => {
        const project = document.querySelector('#project');
        project.value = link.dataset.project;
        project.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });

    if (rows.length) {
      showPreview(rows[0].dataset.service);
      services.dataset.servicePreview = '';
    }
  }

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
    });

    document.querySelectorAll('[data-reveal]').forEach((element) => {
      if (element.getBoundingClientRect().top > window.innerHeight) {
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

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const invalid = fields.filter((field) => !validate(field));
      if (invalid.length) {
        invalid[0].focus();
        return;
      }
      const [name, phone, project, message] = fields;
      const lines = [
        prefill.greeting,
        '',
        prefill.intro,
        '',
        prefill.name + ' : ' + name.value.trim(),
        prefill.phone + ' : ' + phone.value.trim(),
        prefill.project + ' : ' + project.selectedOptions[0].textContent,
        '',
        prefill.message + ' :',
        message.value.trim(),
      ];
      const url = new URL(form.dataset.whatsapp);
      url.searchParams.set('text', lines.join('\n'));
      window.open(url.href, '_blank', 'noopener,noreferrer');
    });

    form.querySelector('#form-note').hidden = false;
    form.noValidate = true;
    submit.disabled = false;
    submit.hidden = false;
  }
})();
