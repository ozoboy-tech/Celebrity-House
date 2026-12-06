<?php
$contact = $site['contact'];
$projects = require __DIR__ . '/../solar-house/contact-fields.php';
?>
<header class="shop-page-intro">
  <h1>Contact</h1>
  <p>Écrivez-nous pour un renseignement sur un kit solaire, une commande ou un devis.</p>
</header>

<div class="shop-contact-layout">
  <form class="shop-form shop-contact-form" action="<?= h(site_path('solar-house-contact.php')) ?>" method="post" data-solar-contact>
    <div class="shop-field">
      <label for="solar-contact-project"><?= h($contact['fields']['project']) ?></label>
      <select id="solar-contact-project" name="project" required aria-describedby="solar-contact-error-project">
        <option value=""><?= h($contact['select']) ?></option>
        <?php foreach ($projects as $key => $label): ?>
          <option value="<?= h($key) ?>"><?= h($label) ?></option>
        <?php endforeach; ?>
      </select>
      <span class="shop-field-error" id="solar-contact-error-project" hidden><?= h($contact['errors']['project']) ?></span>
    </div>

    <fieldset class="shop-contact-event" data-event-fields hidden disabled>
      <legend>Détails de l’événement (facultatifs)</legend>
      <?php foreach (['event_date' => 'date', 'event_location' => 'text', 'event_guests' => 'number'] as $field => $type): ?>
        <div class="shop-field">
          <label for="solar-contact-<?= h($field) ?>"><?= h($contact['fields'][$field]) ?></label>
          <input id="solar-contact-<?= h($field) ?>" name="<?= h($field) ?>" type="<?= h($type) ?>"
                 <?= $type === 'text' ? 'maxlength="120"' : ($type === 'number' ? 'min="1" step="1" inputmode="numeric"' : '') ?>
                 aria-describedby="solar-contact-error-<?= h($field) ?>">
          <span class="shop-field-error" id="solar-contact-error-<?= h($field) ?>" hidden><?= h($contact['errors'][$field]) ?></span>
        </div>
      <?php endforeach; ?>
    </fieldset>

    <div class="shop-field">
      <label for="solar-contact-message"><?= h($contact['fields']['message']) ?></label>
      <textarea id="solar-contact-message" name="message" required maxlength="1200" rows="5" aria-describedby="solar-contact-error-message"></textarea>
      <span class="shop-field-error" id="solar-contact-error-message" hidden><?= h($contact['errors']['message']) ?></span>
    </div>
    <div class="shop-field">
      <label for="solar-contact-name"><?= h($contact['fields']['name']) ?></label>
      <input id="solar-contact-name" name="name" required maxlength="100" autocomplete="name" aria-describedby="solar-contact-error-name">
      <span class="shop-field-error" id="solar-contact-error-name" hidden><?= h($contact['errors']['name']) ?></span>
    </div>
    <div class="shop-field">
      <label for="solar-contact-phone"><?= h($contact['fields']['phone']) ?></label>
      <input id="solar-contact-phone" name="phone" type="tel" inputmode="tel" maxlength="32" autocomplete="tel" aria-describedby="solar-contact-error-phone">
      <span class="shop-field-error" id="solar-contact-error-phone" hidden><?= h($contact['errors']['phone']) ?></span>
    </div>
    <div class="sr-only" aria-hidden="true">
      <label for="solar-contact-company">Laissez ce champ vide</label>
      <input id="solar-contact-company" name="company_url" type="text" autocomplete="off" tabindex="-1">
    </div>
    <p class="shop-note"><a class="shop-kit-back" href="#confidentialite">Confidentialité</a></p>
    <p class="shop-field-error" role="alert" data-contact-error hidden></p>
    <p class="shop-note" role="status" data-contact-status hidden></p>
    <button class="shop-primary-button" type="submit" disabled>Envoyer le message</button>
    <noscript><p class="shop-note">Pour envoyer le formulaire, activez JavaScript. Vous pouvez aussi utiliser les coordonnées ci-dessous.</p></noscript>
  </form>

  <address class="shop-contact-details">
    <dl>
      <div><dt>Téléphone</dt><dd><a class="shop-kit-back" href="tel:+<?= h($site['whatsapp']) ?>"><?= h($site['whatsappDisplay']) ?></a></dd></div>
      <div><dt>WhatsApp</dt><dd><a class="shop-secondary-button" href="<?= h(whatsapp_link($site)) ?>" target="_blank" rel="noopener noreferrer"><?= h($site['whatsappDisplay']) ?></a></dd></div>
      <div><dt>E-mail</dt><dd><a class="shop-kit-back" href="mailto:<?= h($site['email']) ?>"><?= h($site['email']) ?></a></dd></div>
      <div><dt>Adresse</dt><dd><?= h($site['city'] . ', ' . $site['country']) ?></dd></div>
      <?php if (!empty($site['hours'])): ?>
        <div><dt>Horaires</dt><dd><?= h($site['hours']) ?></dd></div>
      <?php endif; ?>
    </dl>
  </address>
</div>

<section class="shop-contact-privacy" id="confidentialite" aria-labelledby="shop-privacy-title">
  <h2 id="shop-privacy-title">Confidentialité</h2>
  <p><?= h($site['privacy']['sections']['Données et usage'][0]) ?></p>
  <?php foreach ($site['privacy']['sections']['Demandes et commandes Solar House'] as $paragraph): ?>
    <p><?= h($paragraph) ?></p>
  <?php endforeach; ?>
</section>
