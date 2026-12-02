<section class="section process dark" id="methode" aria-labelledby="process-title">
      <div class="container process-layout">
        <?php section_heading($site['processHeading'], 'process-title', 3); ?>
        <ol class="process-cards">
          <?php foreach ($site['process'] as $i => $step): ?>
            <li class="process-card" data-reveal>
              <span class="step" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
              <h3><?= h($step['title']) ?></h3>
              <p><?= h($step['description']) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>