<nav class="shop-hero-nav" aria-label="Navigation de la boutique">
  <div>
    <a href="<?= h($homeHeroUrl) ?>"<?= $isHome ? ' aria-current="page"' : '' ?>>Accueil</a>
    <a href="<?= h($catalogueUrl) ?>"<?= $isCatalogue ? ' aria-current="page"' : '' ?>>Catalogue</a>
  </div>
  <a class="shop-hero-brand" href="<?= h($homeHeroUrl) ?>" aria-label="Solar House, accueil de la boutique">
    <img src="<?= h(site_path('assets/images/Celebrity-House-logo.svg')) ?>" width="1304" height="796" alt="">
  </a>
  <div>
    <?php if (!$isHome): ?>
      <a href="<?= h($contactUrl) ?>"<?= $isContact ? ' aria-current="page"' : '' ?>>Contact</a>
    <?php endif; ?>
    <a class="shop-cart-link" href="<?= h($cart) ?>"<?= $isCart ? ' aria-current="page"' : '' ?>>
      Panier <span class="shop-cart-count" data-cart-count<?= $isCart ? ' data-empty' : '' ?>>0</span>
    </a>
  </div>
</nav>
