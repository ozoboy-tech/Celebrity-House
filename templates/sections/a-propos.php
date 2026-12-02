<div class="agency-band" id="a-propos">
      <div class="marquee">
        <div class="marquee-window">
          <div class="marquee-track" id="agency-marquee-track">
            <?php foreach ([false, true] as $duplicate): ?>
              <ul class="marquee-list" <?= $duplicate ? 'aria-hidden="true"' : 'aria-label="' . h($ui['marquee']) . '"' ?>>
                <?php foreach ($site['marquee'] as $word): ?>
                  <li><?= h($word) ?><span aria-hidden="true">/</span></li>
                <?php endforeach; ?>
              </ul>
            <?php endforeach; ?>
          </div>
        </div>
        <button class="marquee-control" type="button" data-marquee-toggle
                aria-controls="agency-marquee-track" hidden>
          Mettre en pause le bandeau
        </button>
      </div>

      <section class="section about" aria-labelledby="about-title">
        <div class="container">
          <p class="eyebrow">
            <span aria-hidden="true">01 /</span><?= h($site['about']['label']) ?>
          </p>
          <div data-agency-scroll>
            <<?= $sectionTitleTag ?> class="editorial" id="about-title" data-agency-proximity>
              <?= h($site['about']['title']) ?>
            </<?= $sectionTitleTag ?>>
            <p class="subtle"><?= h($site['about']['description']) ?></p>
          </div>
        </div>
      </section>
    </div>