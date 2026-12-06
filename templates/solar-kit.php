<div class="shop-kit-layout">
  <div class="shop-kit-intro">
    <a class="shop-kit-back" href="<?= h($catalogueUrl) ?>">Tous les kits</a>
    <h1 data-kit-reveal><?= h($product['name']) ?></h1>
    <p class="shop-kit-description"><?= h($product['description']) ?></p>
  </div>

  <aside class="shop-kit-buy" aria-label="Achat du kit">
    <?php solar_metrics($kit, $product); ?>
    <p class="shop-note">Taxes incluses. Installation et livraison en supplément.</p>
    <p class="shop-stock" data-stock="<?= h($kit) ?>">Disponibilité à confirmer</p>
    <button class="shop-primary-button" type="button" data-add-kit="<?= h($kit) ?>" disabled>Ajouter au panier</button>
    <p class="shop-add-status" role="status" data-add-status></p>
    <noscript><p class="shop-note">Activez JavaScript pour ajouter un kit au panier.</p></noscript>
  </aside>

  <div class="shop-kit-sections">
    <?php foreach ([
        'uses' => 'Usages',
        'equipment' => 'Composition type',
        'options' => 'Options à confirmer',
        'limits' => 'Limites et conditions',
    ] as $key => $heading): ?>
      <?php if (!empty($product[$key])): ?>
        <section class="shop-kit-section" aria-labelledby="shop-kit-<?= h($key) ?>" data-kit-reveal>
          <h2 id="shop-kit-<?= h($key) ?>"><?= h($heading) ?></h2>
          <ul role="list">
            <?php foreach ($product[$key] as $text): ?>
              <li><?= h($text) ?></li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>

<div class="shop-kit-mobile" data-kit-mobile-bar hidden>
  <button class="shop-primary-button" type="button" data-kit-mobile-add disabled>Ajouter au panier</button>
</div>
