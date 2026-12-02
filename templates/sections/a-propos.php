<div class="agency-band" id="a-propos">
      <div class="marquee">
        <div class="marquee-window">
          <div class="marquee-track">
            <?php foreach ([false, true] as $duplicate): ?>
              <ul class="marquee-list" <?= $duplicate ? 'aria-hidden="true"' : 'aria-label="' . h($ui['marquee']) . '"' ?>>
                <?php foreach ($site['marquee'] as $word): ?>
                  <li><?= h($word) ?><span aria-hidden="true">/</span></li>
                <?php endforeach; ?>
              </ul>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php require __DIR__ . '/agence-intro.php'; ?>
    </div>