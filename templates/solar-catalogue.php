<header class="shop-page-intro">
  <h1>Catalogue</h1>
  <p>Comparez les usages, les puissances et les prix estimés pour choisir votre kit solaire.</p>
  <p class="shop-note" id="shop-catalogue-note">Taxes incluses. Installation et livraison en supplément. Disponibilité à confirmer.</p>
</header>

<div class="shop-list-columns shop-list-grid" aria-hidden="true">
  <span>Kit</span><span>Puissance</span><span>Prix estimé TTC</span><span>Action</span>
</div>
<ul class="shop-catalogue-list" role="list" aria-describedby="shop-catalogue-note">
  <?php foreach ($catalogue as $id => $entry): ?>
    <li class="shop-catalogue-row">
      <a class="shop-list-link shop-list-grid" href="<?= h($cartProducts[$id]['url']) ?>"
         aria-labelledby="shop-kit-action-<?= h($id) ?> shop-kit-name-<?= h($id) ?>">
        <div class="shop-list-product">
          <h2 id="shop-kit-name-<?= h($id) ?>"><?= h($entry['name']) ?></h2>
          <p><?= h($entry['subtitle']) ?></p>
          <p class="shop-stock" data-stock="<?= h($id) ?>" data-catalogue-stock hidden></p>
        </div>
        <?php solar_metrics($id, $entry); ?>
        <span class="shop-list-action" id="shop-kit-action-<?= h($id) ?>">Voir la fiche</span>
      </a>
      <button class="shop-secondary-button shop-list-add" type="button" data-add-kit="<?= h($id) ?>"
              aria-label="Ajouter au panier · <?= h($entry['name']) ?>" disabled>Ajouter au panier</button>
    </li>
  <?php endforeach; ?>
</ul>
<p class="sr-only" data-add-status role="status"></p>
