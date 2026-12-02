<section class="section contact-section dark" id="contact" aria-labelledby="contact-title">
      <div class="container contact-layout">
        <div class="contact-intro">
           <p class="eyebrow"><span aria-hidden="true">07 /</span><?= h($site['nav']['contact']) ?></p>
          <<?= $sectionTitleTag ?> id="contact-title"><?= h($contact['title']) ?></<?= $sectionTitleTag ?>>
          <p class="subtle"><?= h($contact['description']) ?></p>
          <address class="contact-details">
            <p><strong><?= h($ui['whatsapp']) ?></strong><a href="<?= h(whatsapp_link($site)) ?>"><?= h($site['whatsappDisplay']) ?></a></p>
            <p><strong><?= h($ui['email']) ?></strong><a href="<?= h('mailto:' . $site['email']) ?>"><?= h($site['email']) ?></a></p>
            <p><strong><?= h($contact['place']) ?></strong><?= h($site['city'] . ', ' . $site['country']) ?></p>
            <?php if ($site['hours'] !== null): ?><p><strong><?= h($contact['hours']) ?></strong><?= h($site['hours']) ?></p><?php endif; ?>
          </address>
        </div>

        <?php
        $stepper = $contact['stepper'];
        $stepTitleTag = $isSectionPage ? 'h2' : 'h3';
        $selectedProject = $isSectionPage ? ($_GET['projet'] ?? null) : null;
        $referenceSlug = $isSectionPage ? ($_GET['realisation'] ?? '') : '';
        $reference = is_string($referenceSlug) ? ($site['projects'][$referenceSlug] ?? null) : null;
        if ($reference !== null) {
            $selectedProject = $reference['serviceKey'];
        }
        ?>
        <form class="contact-form" id="contact-form" method="post"
          data-whatsapp="<?= h(whatsapp_link($site)) ?>"
          data-prefill="<?= h(json_encode($contact['prefill'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">

          <p class="form-note">
            <?= h($contact['privacyNotice']) ?>
            <a href="<?= h(site_path('confidentialite.php')) ?>"><?= h($site['privacy']['title']) ?></a>
          </p>
          <ol class="contact-stepper" aria-label="<?= h($stepper['label']) ?>" data-contact-progress hidden>
            <?php foreach ($stepper['steps'] as $index => $step): ?>
              <li>
                <span class="contact-stepper__number" aria-hidden="true">
                  <span class="contact-stepper__index"><?= $index + 1 ?></span>
                  <span class="contact-stepper__check">✓</span>
                </span>
                <span><?= h($step['label']) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-project">
            <<?= $stepTitleTag ?> id="contact-step-project" tabindex="-1"><?= h($stepper['steps'][0]['title']) ?></<?= $stepTitleTag ?>>

            <div class="field">
              <label for="project"><?= h($contact['fields']['project']) ?></label>
              <select id="project" name="project" required aria-describedby="project-error">
                <option value=""><?= h($contact['select']) ?></option>
                <?php foreach ($site['services'] as $key => $service): ?>
                  <option value="<?= h($key) ?>"<?= $selectedProject === $key ? ' selected' : '' ?>><?= h($service['title']) ?></option>
                <?php endforeach; ?>
                <option value="autre"><?= h($contact['other']) ?></option>
              </select>
              <p class="field-error" id="project-error" hidden><?= h($contact['errors']['project']) ?></p>
            </div>

            <fieldset class="contact-event-fields" data-event-fields hidden disabled>
              <legend>Détails de l’événement (facultatifs)</legend>

              <div class="field">
                <label for="event-date"><?= h($contact['fields']['event_date']) ?></label>
                <input id="event-date" name="event_date" type="date" aria-describedby="event-date-error">
                <p class="field-error" id="event-date-error" hidden><?= h($contact['errors']['event_date']) ?></p>
              </div>

              <div class="field">
                <label for="event-location"><?= h($contact['fields']['event_location']) ?></label>
                <input id="event-location" name="event_location" maxlength="120" aria-describedby="event-location-error">
                <p class="field-error" id="event-location-error" hidden><?= h($contact['errors']['event_location']) ?></p>
              </div>

              <div class="field">
                <label for="event-guests"><?= h($contact['fields']['event_guests']) ?></label>
                <input id="event-guests" name="event_guests" type="number" min="1" step="1"
                       inputmode="numeric" aria-describedby="event-guests-error">
                <p class="field-error" id="event-guests-error" hidden><?= h($contact['errors']['event_guests']) ?></p>
              </div>
            </fieldset>

            <div class="field">
              <label for="message"><?= h($contact['fields']['message']) ?></label>
              <textarea id="message" name="message" required maxlength="1200" rows="4" aria-describedby="message-error"><?= h($reference['contactMessage'] ?? '') ?></textarea>
              <p class="field-error" id="message-error" hidden><?= h($contact['errors']['message']) ?></p>
            </div>
          </section>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-details">
            <<?= $stepTitleTag ?> id="contact-step-details" tabindex="-1"><?= h($stepper['steps'][1]['title']) ?></<?= $stepTitleTag ?>>

            <div class="field">
              <label for="name"><?= h($contact['fields']['name']) ?></label>
              <input id="name" name="name" required maxlength="100" autocomplete="name" aria-describedby="name-error">
              <p class="field-error" id="name-error" hidden><?= h($contact['errors']['name']) ?></p>
            </div>

            <div class="field">
              <label for="phone"><?= h($contact['fields']['phone']) ?></label>
              <input id="phone" name="phone" type="tel" inputmode="tel" maxlength="32" autocomplete="tel" aria-describedby="phone-error">
              <p class="field-error" id="phone-error" hidden><?= h($contact['errors']['phone']) ?></p>
            </div>
          </section>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-review" hidden>
            <<?= $stepTitleTag ?> id="contact-step-review" tabindex="-1"><?= h($stepper['steps'][2]['title']) ?></<?= $stepTitleTag ?>>

            <dl class="contact-step__summary">
              <?php foreach (['project', 'event_date', 'event_location', 'event_guests', 'message', 'name', 'phone'] as $name): ?>
                <div>
                  <dt><?= h($contact['prefill'][$name]) ?></dt>
                  <dd data-contact-value="<?= h($name) ?>"></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <p class="form-note" id="form-note"><?= h($contact['note']) ?></p>
          </section>

          <div class="contact-step__actions" data-contact-actions hidden>
            <button class="contact-step__back" type="button" data-contact-back hidden>
              <?= icon('previous') ?><?= h($stepper['back']) ?>
            </button>

            <button class="button" type="submit" disabled>
              <span data-contact-next><?= h($stepper['next']) ?></span>
              <span data-contact-finish hidden><?= h($stepper['finish']) ?></span>
              <?= icon('arrow') ?>
            </button>
          </div>

          <div class="contact-step__direct">
            <?= external_link($contact['direct'], whatsapp_link($site)) ?>
          </div>
        </form>
      </div>
    </section>
