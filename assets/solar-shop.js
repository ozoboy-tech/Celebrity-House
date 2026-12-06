(() => {
  'use strict';

  const shop = document.querySelector('[data-solar-shop]');
  if (!shop) return;

  const checkout = shop.querySelector('[data-checkout]');
  const products = JSON.parse(shop.dataset.products);
  const endpoint = shop.dataset.endpoint;
  const storageKey = 'solar-house.cart.v1';
  const maximum = 99;
  const moneyFormat = new Intl.NumberFormat('fr-FR');
  const dateFormat = new Intl.DateTimeFormat('fr-FR', {
    dateStyle: 'medium',
    timeStyle: 'short',
    timeZone: 'UTC',
  });
  const money = (amount) => amount === null ? 'À confirmer' : moneyFormat.format(amount) + ' FCFA';
  let availability = {};
  let cart = readCart();

  function readCart() {
    try {
      const items = JSON.parse(localStorage.getItem(storageKey) || '{}');
      return Object.fromEntries(Object.keys(products)
        .filter((id) => Number.isInteger(items?.[id]) && items[id] > 0 && items[id] <= maximum)
        .map((id) => [id, items[id]]));
    } catch {
      return {};
    }
  }

  function paintCount() {
    const total = Object.values(cart).reduce((sum, quantity) => sum + quantity, 0);
    for (const count of document.querySelectorAll('[data-cart-count]')) {
      count.textContent = String(total);
      if (checkout) count.toggleAttribute('data-empty', total === 0);
    }
  }

  function saveCart() {
    let saved = true;
    try {
      localStorage.setItem(storageKey, JSON.stringify(cart));
    } catch {
      saved = false;
    }
    paintCount();
    return saved;
  }

  function element(tag, text, className) {
    const node = document.createElement(tag);
    if (text !== undefined) node.textContent = text;
    if (className) node.className = className;
    return node;
  }

  function describeAvailability(item) {
    if (item.availability === 'delayed') {
      return item.delay ? 'Délai indiqué · ' + item.delay : 'Délai à confirmer';
    }
    return item.availability === 'available' ? 'Disponible' : 'Disponibilité à confirmer';
  }

  async function fetchApi(action, data) {
    const url = new URL(endpoint, window.location.href);
    if (action) url.searchParams.set('action', action);
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 15000);
    try {
      const response = await fetch(url, {
        method: data ? 'POST' : 'GET',
        headers: data ? { 'Content-Type': 'application/json', Accept: 'application/json' } : { Accept: 'application/json' },
        body: data ? JSON.stringify(data) : undefined,
        cache: 'no-store',
        signal: controller.signal,
      });
      let result;
      try {
        result = await response.json();
      } catch {
        throw new Error('Validation momentanément indisponible. Réessayez dans quelques instants.');
      }
      if (!response.ok) {
        const error = new Error(result.error || 'La validation a échoué. Réessayez dans quelques instants.');
        error.status = response.status;
        throw error;
      }
      return result;
    } catch (error) {
      if (error.name === 'AbortError' || error instanceof TypeError) {
        throw new Error('Le serveur n’a pas répondu. Réessayez dans quelques instants.');
      }
      throw error;
    } finally {
      clearTimeout(timeout);
    }
  }

  function loadAvailability(state) {
    availability = state.products;
    for (const price of shop.querySelectorAll('[data-price]')) {
      const item = availability[price.dataset.price];
      if (item?.price == null) continue;
      price.textContent = money(item.price);
      const product = price.closest('.shop-metrics');
      product.querySelector('[data-price-label]').textContent = 'Prix TTC';
      const reference = product.querySelector('[data-reference]');
      if (item.reference) {
        reference.textContent = 'Configuration · ' + item.reference;
        reference.hidden = false;
      }
    }
    for (const stock of shop.querySelectorAll('[data-stock]')) {
      const item = availability[stock.dataset.stock];
      if (!item) continue;
      if (stock.hasAttribute('data-catalogue-stock') && item.availability === 'pending') {
        stock.hidden = true;
        continue;
      }
      stock.textContent = describeAvailability(item);
      stock.hidden = false;
    }
    const catalogueNote = shop.querySelector('[data-catalogue-availability]');
    if (catalogueNote) {
      catalogueNote.hidden = Object.keys(products).every((id) => {
        const status = availability[id]?.availability;
        return status === 'available' || status === 'delayed';
      });
    }
  }

  function newAttempt() {
    if (crypto.randomUUID) return crypto.randomUUID();
    const bytes = crypto.getRandomValues(new Uint8Array(16));
    bytes[6] = (bytes[6] & 15) | 64;
    bytes[8] = (bytes[8] & 63) | 128;
    const hex = Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');
    return [hex.slice(0, 8), hex.slice(8, 12), hex.slice(12, 16), hex.slice(16, 20), hex.slice(20)].join('-');
  }

  function summary(result) {
    const content = document.createDocumentFragment();
    const lines = element('ul', undefined, 'shop-summary-items');
    lines.setAttribute('role', 'list');
    for (const item of result.items) {
      const line = element('li');
      line.append(element('strong', item.quantity + ' × ' + item.name));
      if (item.reference) {
        line.append(element('p', 'Configuration · ' + item.reference, 'shop-note'));
      }
      if (item.unitPrice !== null) {
        line.append(element('p', money(item.unitPrice) + ' par kit · ' + money(item.lineTotal), 'shop-note'));
      }
      if (item.delay || item.availability !== 'available') {
        line.append(element('p', describeAvailability(item), 'shop-note'));
      }
      lines.append(line);
    }
    content.append(lines);
    const totals = element('dl', undefined, 'shop-totals');
    const amounts = [
      ['Sous-total TTC', result.subtotal],
      ['Livraison', result.delivery],
      ['Total TTC', result.total],
    ];
    for (const [label, amount] of amounts) {
      const row = element('div');
      row.append(element('dt', label), element('dd', money(amount)));
      totals.append(row);
    }
    content.append(totals);
    return content;
  }

  function setupCart(checkout) {
    const lines = shop.querySelector('[data-cart-items]');
    const empty = shop.querySelector('[data-cart-empty]');
    const status = shop.querySelector('[data-cart-status]');
    const cartError = shop.querySelector('[data-cart-error]');
    const orderError = shop.querySelector('[data-order-error]');
    const review = shop.querySelector('[data-review]');
    const reviewContent = shop.querySelector('[data-review-content]');
    const orderDetails = shop.querySelector('[data-order-details]');
    const form = shop.querySelector('[data-order-form]');
    const previewButton = shop.querySelector('[data-preview]');
    const submitButton = shop.querySelector('[data-submit-order]');
    const city = shop.querySelector('[data-delivery-city]');
    const direct = shop.querySelector('[name="shop-payment"][value="direct"]');
    const paymentNote = shop.querySelector('[data-payment-note]');
    const receipt = shop.querySelector('[data-receipt]');
    const mobileBar = shop.querySelector('[data-cart-mobile-bar]');
    const mobileAction = mobileBar.querySelector('[data-cart-mobile-action]');
    const narrow = matchMedia('(max-width: 819px)');
    const visibleActions = new Map();
    const fields = Array.from(form.elements).filter((field) => field.willValidate && field.name);
    const fieldErrors = new Map(Array.from(shop.querySelectorAll('[data-field-error]'), (node) => [
      node.dataset.fieldError, node,
    ]));
    let quote = null;
    let attempt = null;
    let previewVersion = 0;
    let submitting = false;
    let finished = false;

    function announce(node, message = '') {
      node.textContent = message;
      node.hidden = message === '';
    }

    function updateMobileAction() {
      const primary = quote ? submitButton : previewButton;
      const show = narrow.matches && !checkout.hidden && !finished && Object.keys(cart).length !== 0
        && visibleActions.get(primary) === false;
      if (!show && document.activeElement === mobileAction && !checkout.hidden && !primary.disabled) {
        primary.focus({ preventScroll: true });
      }
      mobileAction.textContent = primary.disabled && status.textContent ? status.textContent : primary.textContent;
      mobileAction.disabled = primary.disabled;
      mobileBar.hidden = !show;
    }

    function setReviewVisible(visible) {
      review.hidden = !visible;
      orderDetails.hidden = !visible;
    }

    function showFieldError(field, message = '') {
      const node = fieldErrors.get(field.name);
      if (!node) return;
      announce(node, message);
      if (message) field.setAttribute('aria-invalid', 'true');
      else field.removeAttribute('aria-invalid');
    }

    function validateFields(inputs) {
      let firstInvalid;
      for (const field of inputs) {
        showFieldError(field, field.validity.valid ? '' : field.validationMessage);
        if (!field.validity.valid) firstInvalid ??= field;
      }
      firstInvalid?.focus();
      return !firstInvalid;
    }

    function serverField(error) {
      if (error.status !== 422) return null;
      const names = {
        'Vérifiez le champ « Nom ».': 'name',
        'Vérifiez le champ « Téléphone ».': 'phone',
        'Vérifiez le champ « Ville ou localité ».': 'city',
        'Vérifiez le champ « Adresse de livraison ».': 'address',
        'Vérifiez le champ « E-mail ».': 'email',
        'Renseignez un numéro de téléphone valide.': 'phone',
        'Renseignez une adresse e-mail valide.': 'email',
      };
      const field = fields.find((input) => input.name === names[error.message]);
      if (field) showFieldError(field, error.message);
      return field;
    }

    function invalidateQuote() {
      previewVersion++;
      quote = null;
      attempt = null;
      setReviewVisible(false);
      status.textContent = '';
      previewButton.disabled = false;
      announce(cartError);
      announce(orderError);
      updateMobileAction();
    }

    function focusRemainingItem() {
      const link = lines.querySelector('.shop-cart-item:not([data-removing]) a');
      link?.focus();
    }

    function removeItem(entry, id) {
      if (submitting || !Object.hasOwn(cart, id)) return;
      entry.dataset.removing = '';
      focusRemainingItem();
      entry.inert = true;

      delete cart[id];
      saveCart();
      invalidateQuote();

      const finish = () => {
        if (!entry.isConnected) return;
        entry.remove();
        if (lines.childElementCount || Object.keys(cart).length) return;
        checkout.hidden = true;
        empty.hidden = false;
        empty.querySelector('a')?.focus();
        if (!reducedMotion.matches) empty.animate?.([{ opacity: 0 }, { opacity: 1 }], 180);
        updateMobileAction();
      };

      if (reducedMotion.matches || !entry.animate) {
        finish();
        return;
      }
      const height = entry.getBoundingClientRect().height;
      entry.style.overflow = 'hidden';
      const animation = entry.animate([
        { height: height + 'px', opacity: 1 },
        { height: '0px', opacity: 0, borderTopWidth: '0px', borderBottomWidth: '0px' },
      ], { duration: 220, easing: 'ease-in-out', fill: 'forwards' });
      animation.finished.then(finish, finish);
    }

    function renderCart() {
      const entries = Object.entries(cart);
      checkout.hidden = entries.length === 0;
      empty.hidden = entries.length !== 0;
      lines.replaceChildren();
      for (const [id, quantity] of entries) {
        const product = products[id];
        const info = element('div', undefined, 'shop-cart-info');
        const link = element('a', product.name);
        link.href = product.url;
        const price = element('p', undefined, 'shop-note');
        const stock = element('p', undefined, 'shop-note');
        price.dataset.linePrice = id;
        stock.dataset.lineStock = id;
        info.append(link, element('p', product.power, 'shop-note'), price, stock);

        const actions = element('div', undefined, 'shop-cart-actions');
        const quantityField = element('div', undefined, 'shop-quantity');
        const label = element('label', 'Quantité', 'shop-quantity__label sr-only');
        const stepper = element('div', undefined, 'shop-stepper');
        const input = element('input');
        input.type = 'number';
        input.id = 'shop-quantity-' + id;
        input.inputMode = 'numeric';
        input.min = '1';
        input.max = String(maximum);
        input.step = '1';
        input.value = String(quantity);
        input.setAttribute('aria-label', 'Quantité · ' + product.name);
        label.htmlFor = input.id;

        function makeStep(icon, label, difference) {
          const button = element('button', undefined, 'shop-quantity-step');
          button.type = 'button';
          button.setAttribute('aria-label', label + ' · ' + product.name);
          button.append(shop.querySelector(`[data-quantity-icon="${icon}"]`).content.cloneNode(true));
          button.addEventListener('click', () => {
            input.value = String(cart[id] + difference);
            input.dispatchEvent(new Event('input'));
          });
          return button;
        }

        const minus = makeStep('minus', 'Diminuer la quantité', -1);
        const plus = makeStep('plus', 'Augmenter la quantité', 1);
        const updateStepButtons = () => {
          minus.disabled = cart[id] <= 1;
          plus.disabled = cart[id] >= maximum;
        };
        const validQuantity = () => Number.isInteger(input.valueAsNumber) && input.valueAsNumber >= 1 && input.valueAsNumber <= maximum;
        const storeQuantity = () => {
          cart[id] = input.valueAsNumber;
          saveCart();
          updateStepButtons();
        };

        input.addEventListener('input', () => {
          invalidateQuote();
          if (validQuantity()) storeQuantity();
        });
        input.addEventListener('change', () => {
          if (validQuantity()) {
            if (input.valueAsNumber !== cart[id]) {
              invalidateQuote();
              storeQuantity();
            }
            return;
          }
          input.value = String(cart[id]);
          announce(cartError, 'Choisissez une quantité entre 1 et ' + maximum + '.');
        });
        updateStepButtons();
        stepper.append(minus, input, plus);
        quantityField.append(label, stepper);

        const entry = element('li', undefined, 'shop-cart-item');
        const inner = element('div', undefined, 'shop-cart-item__inner');
        const remove = element('button', 'Retirer', 'shop-cart-remove');
        remove.type = 'button';
        remove.setAttribute('aria-label', 'Retirer · ' + product.name);
        remove.addEventListener('click', () => removeItem(entry, id));
        actions.append(quantityField, remove);
        inner.append(info, actions);
        entry.append(inner);
        lines.append(entry);
      }
      paintCartPrices();
      updateMobileAction();
    }

    function paintCartPrices() {
      for (const price of lines.querySelectorAll('[data-line-price]')) {
        const id = price.dataset.linePrice;
        const item = availability[id];
        price.textContent = item?.price == null ? 'Estimation · ' + products[id].estimatedPrice : money(item.price) + ' TTC par kit';
      }
      for (const stock of lines.querySelectorAll('[data-line-stock]')) {
        const item = availability[stock.dataset.lineStock];
        stock.textContent = item ? describeAvailability(item) : '';
      }
    }

    function showReceipt(result) {
      finished = true;
      checkout.hidden = true;
      empty.hidden = true;
      receipt.hidden = false;
      cart = {};
      saveCart();
      status.textContent = '';
      announce(cartError);
      updateMobileAction();
      const title = receipt.querySelector('[data-receipt-title]');
      title.textContent = result.kind === 'order' ? 'Commande enregistrée' : 'Demande reçue';
      const date = new Date(result.date);
      const stamp = Number.isNaN(date.getTime()) ? result.date : dateFormat.format(date) + ' UTC';
      receipt.querySelector('[data-receipt-reference]').textContent = result.reference + ' · ' + stamp;
      const content = receipt.querySelector('[data-receipt-content]');
      content.replaceChildren(summary(result));
      if (result.kind === 'request') {
        content.append(element('p', 'L’équipe vous recontactera pour confirmer les tarifs ou les délais.', 'shop-notice'));
      } else if (result.paymentInstructions && result.payment === 'direct') {
        const instructions = result.paymentInstructions;
        const recipient = instructions.provider ? instructions.provider + ' · ' + instructions.number : instructions.number;
        const transfer = element('div', undefined, 'shop-notice');
        transfer.append(element('strong', 'Paiement direct à effectuer'), element('p', recipient));
        content.append(transfer);
      } else if (result.payment === 'delivery') {
        content.append(element('p', 'Paiement à la livraison', 'shop-notice'));
      }
      title.focus();
    }

    async function preview() {
      if (submitting || finished || !Object.keys(cart).length || !validateFields([city])) return;
      invalidateQuote();
      const version = previewVersion;
      const items = Object.entries(cart).map(([id, quantity]) => ({ id, quantity }));
      const payment = direct.checked ? 'direct' : 'delivery';
      const body = { items, payment, city: city.value.trim() };
      previewButton.disabled = true;
      status.textContent = 'Vérification du panier en cours…';
      updateMobileAction();
      try {
        const response = await fetchApi('preview', body);
        if (version !== previewVersion) return;
        quote = { response, body };
        reviewContent.replaceChildren(summary(response));
        setReviewVisible(true);
        if (response.kind === 'request') {
          reviewContent.prepend(element('p', response.reason || 'Le prix final ou les délais restent à confirmer.', 'shop-notice'));
        }
        submitButton.textContent = response.kind === 'order' ? 'Confirmer la commande' : 'Envoyer la demande';
        updateMobileAction();
        review.querySelector('h2').focus();
      } catch (error) {
        if (version === previewVersion) {
          const field = serverField(error);
          if (field) field.focus();
          else announce(cartError, error.message);
        }
      } finally {
        if (version === previewVersion) {
          previewButton.disabled = false;
          status.textContent = '';
          updateMobileAction();
        }
      }
    }

    async function submit(event) {
      event.preventDefault();
      if (!quote || submitting || finished || !validateFields(fields)) return;
      announce(orderError);
      const { response, body } = quote;
      const customer = Object.fromEntries(
        Array.from(new FormData(form), ([key, value]) => [key, value.trim()])
      );
      const payload = { items: body.items, payment: body.payment, customer, revision: response.revision };
      const signature = JSON.stringify(payload);
      if (!attempt || attempt.signature !== signature) attempt = { signature, id: newAttempt() };
      submitting = true;
      const submitLabel = submitButton.textContent;
      const controls = Array.from(checkout.querySelectorAll('input, textarea, button'))
        .filter((control) => !control.disabled);
      controls.forEach((control) => { control.disabled = true; });
      status.textContent = 'Enregistrement en cours…';
      submitButton.textContent = status.textContent;
      updateMobileAction();
      let focusTarget;
      try {
        const result = await fetchApi('submit', { ...payload, attempt: attempt.id });
        showReceipt(result);
      } catch (error) {
        if (error.status === 409) {
          invalidateQuote();
          announce(cartError, error.message);
          focusTarget = previewButton;
        } else {
          focusTarget = serverField(error);
          if (!focusTarget) announce(orderError, error.message);
        }
      } finally {
        submitting = false;
        controls.forEach((control) => { control.disabled = false; });
        submitButton.textContent = submitLabel;
        status.textContent = '';
        updateMobileAction();
        focusTarget?.focus();
      }
    }

    previewButton.addEventListener('click', preview);
    form.noValidate = true;
    for (const field of fields) {
      const error = fieldErrors.get(field.name);
      if (error) field.setAttribute('aria-describedby', error.id);
      field.addEventListener('input', () => showFieldError(field));
    }
    city.addEventListener('input', invalidateQuote);
    city.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        preview();
      }
    });
    for (const input of shop.querySelectorAll('[name="shop-payment"]')) {
      input.addEventListener('change', invalidateQuote);
    }
    form.addEventListener('submit', submit);
    if ('IntersectionObserver' in window) {
      const observeActions = new IntersectionObserver((entries) => {
        for (const entry of entries) visibleActions.set(entry.target, entry.isIntersecting);
        updateMobileAction();
      });
      observeActions.observe(previewButton);
      observeActions.observe(submitButton);
      narrow.addEventListener('change', updateMobileAction);
      mobileAction.addEventListener('click', () => {
        if (quote) form.requestSubmit(submitButton);
        else previewButton.click();
      });
    }
    shop.querySelector('[data-print]').addEventListener('click', () => window.print());
    window.addEventListener('storage', (event) => {
      if (event.key !== storageKey || submitting || finished) return;
      cart = readCart();
      paintCount();
      invalidateQuote();
      renderCart();
    });
    renderCart();
    fetchApi().then((state) => {
      loadAvailability(state);
      direct.disabled = !state.directPaymentAvailable;
      paymentNote.textContent = state.directPaymentAvailable
        ? 'Les instructions de paiement direct s’affichent sur la confirmation de commande.'
        : 'Paiement direct indisponible pour le moment.';
      if (!finished) paintCartPrices();
    }).catch(() => {
      paymentNote.textContent = 'Le paiement à la livraison est sélectionné par défaut.';
    });
  }

  paintCount();
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const revealItems = shop.querySelectorAll('.shop-catalogue-row, [data-shop-reveal], [data-kit-reveal], [data-cart-heading]');
  if (revealItems.length && 'IntersectionObserver' in window && !reducedMotion.matches) {
    const reveal = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        if (!entry.target.matches(':focus-within')) entry.target.classList.add('is-revealed');
        reveal.unobserve(entry.target);
      }
    }, { threshold: 0.12 });
    revealItems.forEach((item) => reveal.observe(item));
  }

  for (const add of shop.querySelectorAll('[data-add-kit]')) {
    const message = shop.querySelector('[data-add-status]');
    const bar = shop.querySelector('[data-kit-mobile-bar]');
    const mobileAdd = bar?.querySelector('[data-kit-mobile-add]');
    const counter = document.querySelector('[data-cart-count]');
    add.disabled = false;

    if (mobileAdd && 'IntersectionObserver' in window) {
      const narrow = matchMedia('(max-width: 819px)');
      let buttonOffscreen = false;
      const updateBar = () => {
        const show = narrow.matches && buttonOffscreen;
        if (!show && document.activeElement === mobileAdd) add.focus({ preventScroll: true });
        bar.hidden = !show;
      };
      mobileAdd.disabled = false;
      mobileAdd.addEventListener('click', () => add.click());
      new IntersectionObserver(([entry]) => {
        buttonOffscreen = !entry.isIntersecting;
        updateBar();
      }).observe(add);
      narrow.addEventListener('change', updateBar);
    }

    add.addEventListener('click', () => {
      const id = add.dataset.addKit;
      if ((cart[id] || 0) >= maximum) {
        message.textContent = 'La quantité maximale par kit est atteinte.';
        if (mobileAdd && !bar.hidden) add.focus();
        return;
      }
      cart[id] = (cart[id] || 0) + 1;
      if (saveCart()) {
        message.textContent = 'Ajouté au panier · quantité ' + cart[id];
        if (mobileAdd) {
          add.textContent = 'Ajouté';
          mobileAdd.textContent = 'Ajouté';
          if (!reducedMotion.matches) {
            const activeButton = bar.hidden ? add : mobileAdd;
            activeButton.animate?.([{ scale: 1 }, { scale: 1.025 }, { scale: 1 }], 240);
            counter?.animate?.([{ scale: 1 }, { scale: 1.18 }, { scale: 1 }], 240);
          }
        }
      } else {
        cart[id]--;
        if (!cart[id]) delete cart[id];
        paintCount();
        message.textContent = 'Le navigateur empêche l’enregistrement du panier.';
        if (mobileAdd && !bar.hidden) add.focus();
      }
    });
  }
  if (checkout) {
    setupCart(checkout);
  } else if (shop.querySelector('[data-price]')) {
    fetchApi().then(loadAvailability).catch(() => {});
    window.addEventListener('storage', (event) => {
      if (event.key === storageKey) {
        cart = readCart();
        paintCount();
      }
    });
  }
})();
