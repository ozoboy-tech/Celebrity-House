<section class="section agency-editorial" aria-labelledby="agency-editorial-title">
  <div class="container">
    <div class="section-heading">
      <h2 id="agency-editorial-title">Ce qui guide l’agence</h2>
      <?php if ($site['about']['editorial']['note'] !== ''): ?>
        <p><?= h($site['about']['editorial']['note']) ?></p>
      <?php endif; ?>
    </div>
    <div class="grid agency-editorial__grid">
      <?php foreach ($site['about']['editorial']['topics'] as $topic): ?>
        <article class="agency-editorial__card">
          <h3><?= h($topic['title']) ?></h3>
          <p><?= h($topic['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/agence-details.php'; ?>

<section class="section agency-glossary" id="glossaire" aria-labelledby="agency-glossary-title">
  <div class="container">
    <div class="section-heading">
      <h2 id="agency-glossary-title">Glossaire des métiers</h2>
    </div>
    <dl class="agency-glossary__terms">
      <?php foreach ($site['about']['glossary'] as $key => $definition): ?>
        <div>
          <dt><a href="<?= h(nav_url('services') . '#service-' . rawurlencode($key)) ?>"><?= h($site['services'][$key]['title']) ?></a></dt>
          <dd><?= h($definition) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>

<?php if ($site['features']['team']): ?>
<section class="section agency-team" id="equipe" aria-labelledby="agency-team-title">
  <div class="container">
    <div class="section-heading">
      <h2 id="agency-team-title">Notre équipe</h2>
      <?php if ($site['team']['note'] !== ''): ?>
        <p><?= h($site['team']['note']) ?></p>
      <?php endif; ?>
    </div>
    <div class="grid grid-three">
      <?php foreach ($site['team']['members'] as $member): ?>
        <?php
            $portrait = 'assets/images/equipe/' . $member['photo'];
            if (!is_file(__DIR__ . '/../../' . $portrait)) {
                $portrait = 'assets/images/equipe/portrait-provisoire.svg';
            }
        ?>
        <article class="agency-team__card">
          <div class="agency-team__portrait">
            <?= image_tag(['src' => $portrait, 'width' => 800, 'height' => 800, 'alt' => '']) ?>
          </div>
          <div class="agency-team__body">
            <p class="agency-team__position"><?= h($member['position']) ?></p>
            <h3><?= h($member['name']) ?></h3>
            <p><?= h($member['role']) ?></p>
            <dl class="agency-team__contact">
              <div><dt>Courriel</dt><dd><?= h($member['email']) ?></dd></div>
              <div><dt>Téléphone</dt><dd><?= h($member['phone']) ?></dd></div>
            </dl>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section agency-interventions dark" id="interventions" aria-labelledby="agency-profile-title">
  <div class="container">
    <div class="section-heading">
      <h2 id="agency-profile-title">L’équipe et les interventions</h2>
      <p>Les informations utiles pour préparer une intervention et demander un devis.</p>
    </div>
    <div class="grid grid-three">
      <?php foreach ($site['agencyProfile']['facts'] as $fact): ?>
        <article class="work-card agency-interventions__card">
          <div class="card-copy">
            <h3><?= h($fact['title']) ?></h3>
            <p><?= h($fact['description']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="actions">
      <?= button_link('Présenter mon projet', nav_url('contact') . '#contact-form') ?>
    </div>
  </div>
</section>
