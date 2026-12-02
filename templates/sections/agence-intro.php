<?php $cityTitleTag = $sectionTitleTag === 'h1' ? 'h2' : 'h3'; ?>
<section class="section about agency-intro" aria-labelledby="about-title">
  <div class="container">
    <div>
      <p class="eyebrow">
        <span aria-hidden="true">01 /</span><?= h($site['about']['label']) ?>
      </p>
      <<?= $sectionTitleTag ?> class="editorial" id="about-title" data-agency-proximity>
        <?= h($site['about']['title']) ?>
      </<?= $sectionTitleTag ?>>
    </div>
    <div class="agency-intro__story">
      <<?= $cityTitleTag ?> class="agency-intro__city"><?= h($site['city']) ?></<?= $cityTitleTag ?>>
      <p class="agency-intro__status">Récit fictif provisoire</p>
      <p class="agency-intro__text"><?= h($site['about']['provisionalIntro']) ?></p>
    </div>
  </div>
</section>
