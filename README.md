# Celebrity House Mali

Site d’agence en PHP 8 et JavaScript natif. Sous Wamp, ouvrir le site via Apache. Aucun paquet npm n’est requis. Le fichier .htaccess utilise mod_dir et mod_rewrite pour servir la page 404 avec le statut HTTP 404. Sur un autre serveur, configurer une règle équivalente.

## Déployer sur Netlify

Relier le dépôt et choisir `main` comme branche de production. Netlify lit `netlify.toml` à la racine et exécute `php scripts/build-netlify.php` avec PHP 8.3. Seul le dossier généré `netlify-public` est publié. Il contient les pages HTML, les ressources statiques et les règles qui préservent les liens du site en `.php`, y compris les liens vers les fiches et les formulaires préremplis. Pour vérifier la génération en local, lancer la même commande depuis la racine du dépôt. Le dossier généré est ignoré par Git.

## Texte, coordonnées et publications

Le fichier **content/site.php** rassemble les textes, les services, les coordonnées et les publications. Le formulaire prépare un message à destination du **+223 78 88 88 65**. Le bloc Contact et le pied de page affichent aussi **celebrityhousemali@gmail.com**.

Pour chaque actualité, renseigner la clé **url** avec le lien direct de la publication Facebook. Mettre aussi le lien de l’opération Idéal Plus dans la réalisation correspondante. Une valeur null affiche un lien vers la page de l’agence. Les commentaires « TODO: à valider » repèrent les informations à confirmer, notamment le périmètre des prestations, les délais et les modalités de devis.

Compléter les mentions légales dans le bloc **legal** avec les informations de l’éditeur, du responsable de publication et de l’hébergeur. Renseigner les horaires dans **hours** après confirmation.

## Remplacer les illustrations

Les cinq images WebP livrées sont des illustrations générées. Elles montrent des scènes fictives. Les visuels de l’animation commerciale et de la dégustation sont réutilisés dans les actualités. Les profils de photos se trouvent dans le tableau **$photos** en haut de **content/site.php**.

| Visuel | Fichier dans assets/images/ | Emplacements | Format conseillé |
| --- | --- | --- | --- |
| Accueil | hero.webp | Hero | Paysage, environ 1100 × 730 |
| Promotion | promotion.webp | Service Promotion de produits | Portrait 4:5 |
| Animation | animation.webp | Service Animation commerciale et première actualité | Portrait 4:5, sujets dans la moitié haute |
| Événementiel | evenement.webp | Service Événementiel | Portrait 4:5 |
| Dégustation | the-bamako.webp | Réalisation Idéal Plus et seconde actualité | Paysage 16:10 |

Déposer les photos approuvées dans **assets/images/**. Renseigner le chemin, les dimensions réelles et un texte alternatif bref qui décrit la scène visible. Retirer le champ **note** dans la fiche d’une image lorsqu’elle est remplacée par une vraie photo. Une fiche peut être dupliquée pour donner des visuels distincts à une actualité et à un service. Les formats WebP et AVIF sont adaptés au site.

## Galerie, références et partage

La galerie, les chiffres, les logos et les témoignages sont désactivés. Ajouter les données approuvées aux listes correspondantes dans **content/site.php**, puis activer les flags dans **features**. La clé **examples** fournit leurs structures. Chaque photo de galerie prend aussi une **caption**. Exemple de nom pour les photos approuvées du projet Idéal Plus : **ideal-plus-01.webp**, **ideal-plus-02.webp**, en 1600 × 1000. Confirmer l’autorisation de publier les photos, les logos et les citations.

Renseigner **seo.baseUrl** après publication du site. Pour l’aperçu de partage, ajouter une image JPG de 1200 × 630 dans **assets/images/**, puis renseigner **seo.image** et **seo.imageAlt**. Le site ajoute l’URL canonique et les balises Open Graph correspondantes.

Manrope est hébergée localement. Sa licence accompagne la police dans **assets/fonts/**.
