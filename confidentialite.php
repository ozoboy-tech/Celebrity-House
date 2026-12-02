<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$title = 'Politique de confidentialité';
$description = 'Informations sur les données utilisées pour les demandes adressées à Celebrity House Mali.';
site_head($site, $title . ' | ' . $site['name'], $description);
?>
<body>
  <?php site_header($site); ?>

  <main class="section utility" id="contenu" tabindex="-1">
    <div class="container project-story">
      <h1><?= h($title) ?></h1>

      <section class="project-story__section" aria-labelledby="privacy-form-title">
        <h2 id="privacy-form-title">Demandes via le formulaire</h2>
        <p>Le formulaire prépare sur votre appareil un message qui contient votre nom, le type de projet et les renseignements que vous choisissez de fournir. Le numéro de rappel est facultatif.</p>
        <p>Quand vous choisissez « Ouvrir dans WhatsApp », le message prérempli est transmis à WhatsApp pour ouvrir la conversation. Vous pouvez le relire et le modifier avant de l’envoyer à l’agence.</p>
      </section>

      <section class="project-story__section" aria-labelledby="privacy-agency-title">
        <h2 id="privacy-agency-title">Traitement de votre demande</h2>
        <p>Celebrity House Mali utilise les informations que vous lui communiquez pour répondre à votre demande et échanger sur la prestation envisagée.</p>
        <p>Pour toute question sur vos données ou pour exercer vos droits, écrivez-nous à
          <a href="<?= h('mailto:' . $site['email']) ?>"><?= h($site['email']) ?></a>.
        </p>
      </section>

      <section class="project-story__section" aria-labelledby="privacy-external-title">
        <h2 id="privacy-external-title">Services externes</h2>
        <p>Les liens vers WhatsApp, Facebook et Instagram ouvrent des services externes qui appliquent leurs propres politiques de confidentialité.</p>
      </section>
    </div>
  </main>

  <?php site_footer($site); ?>
</body>
</html>