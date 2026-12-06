<div class="shop-cart-title">
  <a class="shop-kit-back" href="<?= h($catalogueUrl) ?>">Continuer mes achats</a>
  <h1 data-cart-heading>Votre panier</h1>
</div>
<p class="shop-notice" role="alert" data-cart-error hidden></p>
<p class="shop-note" role="status" data-cart-status></p>
<noscript><p class="shop-notice">Activez JavaScript pour consulter et valider le panier.</p></noscript>

<div class="shop-empty" data-cart-empty hidden>
  <p class="shop-note">Votre panier est vide</p>
  <a class="shop-primary-button" href="<?= h($catalogueUrl) ?>">Voir les kits</a>
</div>

<div class="shop-checkout" data-checkout hidden>
  <section class="shop-cart-list-side" aria-labelledby="shop-items-title">
    <h2 id="shop-items-title">Articles sélectionnés</h2>
    <ul class="shop-cart-items" data-cart-items role="list"></ul>
  </section>

  <div class="shop-checkout-side">
    <section class="shop-delivery" aria-labelledby="shop-payment-title">
      <h2 id="shop-payment-title">Livraison et paiement</h2>
      <div class="shop-field">
        <label for="shop-order-city">Ville de livraison</label>
        <input id="shop-order-city" name="city" form="solar-order-form" autocomplete="address-level2"
               minlength="2" maxlength="100" required data-delivery-city aria-describedby="shop-error-city">
        <span class="shop-field-error" id="shop-error-city" data-field-error="city" hidden></span>
      </div>
      <fieldset class="shop-payment">
        <legend class="sr-only">Mode de paiement</legend>
        <label><input type="radio" name="shop-payment" value="delivery" checked> Paiement à la livraison</label>
        <label><input type="radio" name="shop-payment" value="direct" disabled> Paiement direct</label>
      </fieldset>
      <p class="shop-note" data-payment-note></p>
      <p class="shop-note">Taxes incluses. Installation et livraison en supplément.</p>
      <button class="shop-primary-button" type="button" data-preview>Vérifier mon panier</button>
    </section>
    <section class="shop-review" data-review aria-labelledby="shop-review-title" hidden>
      <h2 id="shop-review-title" tabindex="-1">Récapitulatif</h2>
      <div data-review-content></div>
    </section>
  </div>

  <section class="shop-order-details" data-order-details aria-labelledby="shop-order-title" hidden>
    <form class="shop-form" id="solar-order-form" method="post" action="<?= h(site_path('solar-house-api.php')) ?>" data-order-form>
      <h2 id="shop-order-title">Coordonnées de livraison</h2>
      <div class="shop-field shop-field--short">
        <label for="shop-order-name">Nom complet</label>
        <input id="shop-order-name" name="name" autocomplete="name" minlength="2" maxlength="100" required aria-describedby="shop-error-name">
        <span class="shop-field-error" id="shop-error-name" data-field-error="name" hidden></span>
      </div>
      <div class="shop-field shop-field--short">
        <label for="shop-order-phone">Téléphone</label>
        <input id="shop-order-phone" name="phone" autocomplete="tel" type="tel" maxlength="25" required aria-describedby="shop-error-phone">
        <span class="shop-field-error" id="shop-error-phone" data-field-error="phone" hidden></span>
      </div>
      <div class="shop-field">
        <label for="shop-order-address">Adresse ou repère</label>
        <textarea id="shop-order-address" name="address" autocomplete="street-address" minlength="3" maxlength="250"
                  rows="2" required aria-describedby="shop-error-address"></textarea>
        <span class="shop-field-error" id="shop-error-address" data-field-error="address" hidden></span>
      </div>
      <div class="shop-field">
        <label for="shop-order-email">E-mail (facultatif)</label>
        <input id="shop-order-email" name="email" type="email" autocomplete="email" maxlength="254" aria-describedby="shop-error-email">
        <span class="shop-field-error" id="shop-error-email" data-field-error="email" hidden></span>
      </div>
      <p class="shop-note">Vos coordonnées servent au traitement de votre commande ou de votre demande. <a href="<?= h($contactUrl . '#confidentialite') ?>">Confidentialité</a></p>
      <p class="shop-notice" role="alert" data-order-error hidden></p>
      <button class="shop-primary-button" type="submit" data-submit-order>Enregistrer</button>
    </form>
  </section>
</div>

<section class="shop-receipt" data-receipt aria-labelledby="shop-receipt-title" hidden>
  <h1 id="shop-receipt-title" tabindex="-1" data-receipt-title></h1>
  <p data-receipt-reference></p>
  <div data-receipt-content></div>
  <div class="shop-receipt-actions">
    <button class="shop-secondary-button" type="button" data-print>Imprimer la confirmation</button>
    <a class="shop-primary-button" href="<?= h($catalogueUrl) ?>">Retour au catalogue</a>
  </div>
</section>

<div class="shop-cart-mobile" data-cart-mobile-bar hidden>
  <button class="shop-primary-button" type="button" data-cart-mobile-action>Vérifier mon panier</button>
</div>
<template data-quantity-icon="minus"><?= icon('minus') ?></template>
<template data-quantity-icon="plus"><?= icon('plus') ?></template>
