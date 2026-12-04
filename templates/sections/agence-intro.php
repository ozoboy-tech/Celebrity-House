<?php $historyTitleTag = $sectionTitleTag === 'h1' ? 'h2' : 'h3'; ?>
<section class="section about agency-intro<?= $isSectionPage ? ' agency-intro--portrait' : '' ?>" aria-labelledby="about-title">
  <div class="container">
    <?php if ($isSectionPage): ?>
      <h1 class="eyebrow" id="about-title">
        <span aria-hidden="true">01 /</span><?= h($site['about']['label']) ?>
      </h1>
      <div class="agency-intro__portrait">
        <?= image_tag([
            'src' => 'assets/images/chm-directrice-bureau.webp',
            'alt' => 'Mise en scène de la directrice à son bureau, avec le logo Celebrity House et le drapeau malien.',
            'width' => 1448,
            'height' => 1086,
        ]) ?>
      </div>
    <?php else: ?>
      <div>
        <p class="eyebrow">
          <span aria-hidden="true">01 /</span><?= h($site['about']['label']) ?>
        </p>
        <<?= $sectionTitleTag ?> class="editorial" id="about-title" data-agency-proximity>
          <?= h($site['about']['title']) ?>
        </<?= $sectionTitleTag ?>>
      </div>
    <?php endif; ?>
    <div class="agency-intro__story">
      <<?= $historyTitleTag ?> class="agency-intro__heading"><?= h($site['about']['historyTitle']) ?></<?= $historyTitleTag ?>>
      <?php foreach ($site['about']['history'] as $paragraph): ?>
        <p class="agency-intro__text"><?= h($paragraph) ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</section>
