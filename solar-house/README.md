# Boutique Solar House

La boutique PHP utilise le catalogue de `catalogue.php`. L’inventaire des affiches reste dans `inventaire/`. Les fourchettes de prix sont indicatives et s’entendent taxes comprises, hors installation et livraison. Les usages, équipements et options décrivent des configurations types. L’administration renseigne la référence, le prix unitaire exact et le stock de la configuration vendue.

## Exécution

- `solar-house.php` affiche l’accueil. `?view=catalogue` ouvre le catalogue, `?view=contact` le contact, `?kit=...` une fiche et `?view=panier` le panier.
- `solar-house-api.php` reçoit les validations et enregistre les demandes et commandes. Il recalcule les montants en FCFA à partir des données serveur.
- `solar-house-contact.php` valide le formulaire et transmet le message à l’adresse de l’agence définie dans `content/site.php`.
- `solar-house-admin.php` permet de suivre les demandes, de gérer les prix et le stock et de traiter les commandes.

Utiliser un hôte PHP 8.3 ou supérieur avec PDO SQLite, `mbstring` et les sessions PHP. Sous Wamp, activer `pdo_sqlite` et `mbstring` sur la version PHP servie par Apache. En production, servir la boutique en HTTPS, conserver les variables d’environnement dans la configuration du serveur et restreindre les droits d’accès à la base et à ses sauvegardes. Le dossier privé `solar-house/` doit rester inaccessible directement par HTTP. Le `.htaccess` du projet applique cette règle sur Apache.

## Configuration serveur

| Variable | Utilisation |
| --- | --- |
| `SOLAR_DB_PATH` | Chemin absolu de la base SQLite, hors du dépôt et de la racine publique. Le dossier parent doit exister et être accessible en écriture au processus PHP. |
| `SOLAR_ADMIN_PASSWORD_HASH` | Empreinte du mot de passe de l’administrateur, produite par `password_hash()`. |
| `SOLAR_DELIVERY_CITIES` | Villes validées pour le tarif de livraison, séparées par des virgules. |
| `SOLAR_DELIVERY_FEE_FCFA` | Frais de livraison fixes approuvés, en FCFA. Utiliser zéro uniquement si la livraison y est effectivement gratuite. |
| `SOLAR_PAYMENT_NUMBER` | Numéro dédié au paiement direct. Il est remis après l’enregistrement d’une commande éligible, si le client a choisi ce mode. |
| `SOLAR_PAYMENT_PROVIDER` | Libellé facultatif de l’opérateur de paiement direct. |
| `SOLAR_CONTACT_FROM` | Adresse d’expédition autorisée par le service de messagerie de l’hôte PHP. Configurer également le transport de `mail()` sur cet hôte. |
| `SOLAR_PARENT_SITE_URL` | URL publique du site Celebrity House pour une boutique hébergée sur son propre domaine. En local, le lien ouvre l’accueil du projet. |

Une demande est enregistrée lorsque le panier contient une offre sur devis ou que la référence, le tarif, la quantité ou la livraison ne permettent pas de confirmer le total. L’équipe retrouve la demande dans l’administration. Les délais de réapprovisionnement affichés proviennent de l’administration. La configuration Agricole / rural reste sur devis.

Le paiement à la livraison est le choix par défaut. Le paiement direct est facultatif et le rapprochement se fait dans l’administration. La confirmation client peut être imprimée ou enregistrée en PDF avec le navigateur. L’administration présente les commandes et demandes enregistrées. Les notifications par e-mail ou WhatsApp nécessitent une intégration et un destinataire approuvés.

## Vitrine statique et hébergement

Le script `scripts/build-netlify.php` génère les pages Solar House et leurs assets. Pour ouvrir la boutique opérationnelle depuis Netlify, définir `SOLAR_SHOP_URL` à l’URL HTTPS exacte de `solar-house.php` sur l’hôte PHP. Netlify redirige vers cet hôte avec les paramètres de page inchangés. Les envois de contact, les validations de panier et l’administration utilisent cet hôte PHP. Le build sans `SOLAR_SHOP_URL` sert les pages HTML et permet de consulter le catalogue, les fiches et le panier local. L’envoi du formulaire et la validation d’une commande nécessitent l’hôte PHP.

Si un proxy termine la connexion HTTPS, transmettre l’état HTTPS et l’hôte public à PHP dans la configuration du serveur. L’API vérifie l’origine des validations. Avant l’ouverture, faire approuver les prix, les conditions de vente et de livraison ainsi que la conservation des dossiers.
