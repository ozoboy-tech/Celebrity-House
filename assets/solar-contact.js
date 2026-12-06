(() => {
  'use strict';

  const form = document.querySelector('[data-solar-contact]');
  if (!form) return;

  const submit = form.querySelector('[type="submit"]');
  const status = form.querySelector('[data-contact-status]');
  const error = form.querySelector('[data-contact-error]');
  const eventFields = form.querySelector('[data-event-fields]');
  const project = form.elements.namedItem('project');
  const fields = Array.from(form.querySelectorAll('[aria-describedby]'));
  let sending = false;

  function announce(node, text = '') {
    node.textContent = text;
    node.hidden = !text;
  }

  function fieldError(field, invalid) {
    document.getElementById(field.getAttribute('aria-describedby')).hidden = !invalid;
    if (invalid) field.setAttribute('aria-invalid', 'true');
    else field.removeAttribute('aria-invalid');
  }

  function syncEvents() {
    const isEvent = project.value === 'evenement';
    eventFields.hidden = !isEvent;
    eventFields.disabled = !isEvent;
    if (!isEvent) fields.filter((field) => eventFields.contains(field)).forEach((field) => fieldError(field, false));
  }

  function invalid(field) {
    if (!field.validity.valid) return true;
    const value = field.value.trim();
    if (field.name === 'name') {
      return (value.match(/\p{L}/gu) ?? []).length < 2 || !/^[\p{L}\p{M}\p{Zs}\p{Pd}.'’·]+$/u.test(value);
    }
    if (field.name === 'phone' && value) {
      const international = value.startsWith('+');
      const digits = value.replace(/\D/g, '');
      const number = digits.startsWith('00') && !international ? digits.slice(2) : digits;
      return !/^\+?[\d\p{Zs}().-]+$/u.test(value) || !/^\d{8,15}$/.test(number) || (international && number.startsWith('0'));
    }
    return field.name === 'message' && value === '';
  }

  for (const field of fields) {
    field.addEventListener('input', () => {
      if (field.hasAttribute('aria-invalid')) fieldError(field, invalid(field));
    });
  }
  project.addEventListener('change', syncEvents);
  syncEvents();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (sending) return;

    announce(error);
    announce(status);
    const enabled = fields.filter((field) => !field.matches(':disabled'));
    const invalidFields = enabled.filter((field) => {
      const fails = invalid(field);
      fieldError(field, fails);
      return fails;
    });
    if (invalidFields.length > 0) {
      invalidFields[0].focus();
      return;
    }

    const payload = Object.fromEntries(new FormData(form));
    sending = true;
    submit.disabled = true;
    enabled.forEach((field) => { field.disabled = true; });
    const label = submit.textContent;
    submit.textContent = 'Envoi en cours…';
    let focusTarget;
    try {
      const response = await fetch(form.action, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload),
      });
      const result = await response.json();
      if (response.ok && result.sent === true) {
        form.reset();
        syncEvents();
        announce(status, 'Votre message a bien été envoyé.');
      } else if (response.status === 422 && result.fields) {
        const rejected = enabled.filter((field) => Object.hasOwn(result.fields, field.name));
        rejected.forEach((field) => fieldError(field, true));
        focusTarget = rejected[0];
      } else {
        announce(error, result.error || 'L’envoi est indisponible pour le moment.');
      }
    } catch {
      announce(error, 'L’envoi est indisponible pour le moment. Vous pouvez nous joindre avec les coordonnées de cette page.');
    } finally {
      sending = false;
      submit.disabled = false;
      submit.textContent = label;
      enabled.forEach((field) => { field.disabled = false; });
      focusTarget?.focus();
    }
  });

  form.noValidate = true;
  submit.disabled = false;
})();
