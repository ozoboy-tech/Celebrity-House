<footer class="shop-footer<?= $fullFooter ? ' shop-footer--full' : '' ?>"<?= $fullFooter ? ' data-solar-footer' : '' ?>>
  <?php if ($fullFooter): ?>
    <canvas class="shop-footer-stars" aria-hidden="true"></canvas>
    <div class="shop-footer-glow" aria-hidden="true"></div>
    <section class="shop-footer-hero" aria-labelledby="solar-footer-title">
      <h2 class="sr-only" id="solar-footer-title">Solar House</h2>
      <div class="shop-footer-signature" aria-hidden="true">
        <img src="<?= h(site_path('assets/images/solar-signature.svg')) ?>" width="9085" height="1678" alt="" loading="lazy">
        <span class="shop-footer-pen"><span></span></span>
      </div>
      <p class="shop-footer-line" data-footer-reveal>Une énergie simple, pensée pour chaque usage.</p>
      <p class="shop-footer-attribution" data-footer-reveal>Filiale de <a href="<?= h($parentUrl) ?>" target="_blank" rel="noopener">Celebrity House</a> Mali</p>
      <a class="shop-footer-cta" href="<?= h($contactUrl) ?>" data-footer-reveal>
        Un projet solaire ? Parlons-en
        <span class="shop-footer-cta-arrow" aria-hidden="true"><?= icon('arrow') ?></span>
      </a>
    </section>
  <?php endif; ?>

  <div class="shop-footer-bar">
    <p>© <?= gmdate('Y') ?> Solar House</p>
    <nav aria-label="Navigation de pied de page Solar House">
      <a href="<?= h($homeHeroUrl) ?>">Accueil</a>
      <a href="<?= h($catalogueUrl) ?>">Catalogue</a>
      <a href="<?= h($contactUrl) ?>">Contact</a>
    </nav>
    <a class="shop-footer-top" href="#solar-top">
      Haut de page <?= icon('previous') ?>
    </a>
  </div>
</footer>
