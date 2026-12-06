# Inventaire Solar House

Reconnaissance et relevé du 5 décembre 2026 dans `C:/wamp64/www/Celebrity-house-mali`.

## Projet inspecté

Le site utilise PHP 8, HTML, CSS et JavaScript natif. Les pages PHP sont à la racine, les gabarits dans `templates/` et les médias dans `assets/`. Les textes, services et coordonnées vivent dans `content/site.php`. Les réalisations complémentaires, la présentation de l’agence et l’équipe sont réparties entre `content/realisations.php`, `content/agence.php` et `content/equipe.php`. Le script `scripts/build-netlify.php` génère les pages statiques dans `netlify-public/` à partir de la configuration `netlify.toml`.

La copie inspectée ne contient ni espace d’administration, ni base de données détectable, ni dossier `solar-house/sources/`. Le contenu est géré dans les fichiers PHP. La recherche a couvert les textes, le code, la configuration, le HTML généré et les noms de fichiers, notamment ceux des médias. Aucun fichier SQL, JSON métier, PDF, Word, Excel ou CSV n’a été trouvé dans le périmètre inspecté avant la création de cet inventaire. Aucun produit solaire n’a été identifié dans le dépôt. Les correspondances avec le mot « panneau » concernaient le panneau de la CMSS.

Les trois pièces jointes JPEG étaient accessibles et lisibles. La vérification de lecture n’a signalé aucun fichier inaccessible dans la copie de travail, hors métadonnées Git. Le README contient des procédures de déploiement, de remplacement des médias et de configuration du site. Des commentaires de `content/site.php` demandent de valider certaines données existantes. Ces consignes ont été relevées comme documentation et n’ont déclenché aucune modification du site.

## Offres identifiées

**8 offres nommées dans la catégorie « kit solaire »**, toutes au statut `a_confirmer`. Ce nombre correspond aux intitulés relevés. Djiguya et Ménage annoncent la même plage de 500 W à 2 kW et des usages proches. Leur éventuelle équivalence reste à valider. Petite entreprise et Entreprise ont chacun un intitulé et une plage annoncée propres.

| Produit | Prix en FCFA | Sources | Champs manquants |
| --- | --- | --- | --- |
| Kit solaire Djiguya | `A_CONFIRMER` | [Affiche Djiguya](<C:/Users/HP/Desktop/ch/WhatsApp Image 20 at 11.23.11.jpeg>) | Fabricant, disponibilité, références, composition exacte et lien éventuel avec le kit Ménage. |
| Kit solaire Petite entreprise | `A_CONFIRMER` | [Affiche Petite entreprise](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.10.jpeg>) | Fabricants et modèles, disponibilité et composition par configuration. |
| Kit solaire Caméra | `A_CONFIRMER` | [Affiche des six kits, encadré 1](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, modèle, fiche de la caméra et capacité de la batterie. |
| Kit solaire Ménage | `A_CONFIRMER` | [Affiche des six kits, encadré 2](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, références, composition exacte et lien éventuel avec Djiguya. |
| Kit solaire École | `A_CONFIRMER` | [Affiche des six kits, encadré 3](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, références et composition par configuration. |
| Kit solaire Centre de santé | `A_CONFIRMER` | [Affiche des six kits, encadré 4](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, références, composition et fiche du réfrigérateur médical. |
| Kit solaire Entreprise | `A_CONFIRMER` | [Affiche des six kits, encadré 5](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, références et composition par configuration. |
| Kit solaire Agricole / rural | `A_CONFIRMER` | [Affiche des six kits, encadré 6](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>) | Fabricant, disponibilité, dimensionnement, références et composition de chaque configuration. |

### Ce qui est lu dans les affiches

- **Affiche Djiguya.** La capacité annoncée est de 500 W à 2 kW, pour un ménage de 5 à 8 personnes. L’affiche présente la box internet comme une option. [Affiche Djiguya](<C:/Users/HP/Desktop/ch/WhatsApp Image 20 at 11.23.11.jpeg>)
- **Affiche Petite entreprise.** La capacité du kit est annoncée à 3–5 kW. La composition porte explicitement la mention « exemple » et indique notamment 2 à 4 panneaux de 550 W chacun, un onduleur hybride de 3–5 kW et des batteries lithium ou gel avec une capacité annoncée de 5–10 kWh. [Affiche Petite entreprise](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.10.jpeg>)
- **Affiche des six kits.** La caméra est décrite avec le WiFi/4G, la vision nocturne, la détection de mouvement, une batterie intégrée et la surveillance sur téléphone. Les capacités indiquées sont de 500 W à 2 kW pour Ménage, 2–5 kW pour École, 3–10 kW pour Centre de santé et 5–50 kW pour Entreprise. L’offre Agricole / rural indique « selon vos besoins ». [Affiche des six kits](<C:/Users/HP/Desktop/ch/WhatsApp Image 2026-12-05 at 11.23.11.jpeg>)

Les affiches présentent Solar House comme marque commerciale et indiquent « Disponible chez Celebrity House ». Le nom du fabricant et le stock actuel restent à confirmer. Les puissances, capacités et usages sont des indications publicitaires relevées telles qu’elles sont présentées. Les panneaux, onduleurs, batteries et autres composants apparaissent dans des kits ou à titre d’illustration. Aucune référence de vente à l’unité n’est documentée.

### Informations à fournir pour la validation

Le dossier `solar-house/sources/` est l’emplacement prévu pour déposer la liste officielle des produits, les tarifs, les photos, les fiches techniques et les conditions de vente et de livraison.

1. Djiguya et Ménage correspondent-ils à une seule offre ? Petite entreprise et Entreprise ont-ils chacun leurs propres références ? Quels équipements sont également vendus à l’unité ?
2. Pour chaque référence ou configuration, quel est le prix en FCFA ? Quelles offres sont explicitement sur devis ? L’installation, le transport et les taxes sont-ils inclus dans le prix communiqué ?
3. Quels fabricants, modèles et composants correspondent à chaque configuration ? Peux-tu fournir les fiches techniques avec les quantités, puissances, tensions et capacités documentées ?
4. Quels kits sont disponibles aujourd’hui ? Pour chaque kit hors stock ou assemblé à la commande, quel délai faut-il afficher ?
5. Quelles photos sont approuvées pour le catalogue ? Quelles conditions de paiement, de garantie, d’installation et de livraison s’appliquent ?

## Schéma du JSON

Le fichier [inventaire-produits.json](./inventaire-produits.json) contient un tableau d’objets. Quand aucune offre n’est identifiée, le fichier prend la forme `[]`.

| Champ | Format et règle |
| --- | --- |
| `id` | Chaîne unique en minuscules, générée à partir du nom de l’offre. |
| `nom` | Intitulé lu dans la source. |
| `categorie` | Chaîne issue de la désignation de l’offre ou `A_CONFIRMER`. |
| `marque_fabricant` | Fabricant ou marque fabricant documentée, ou `A_CONFIRMER`. |
| `description_courte` | Reformulation des usages annoncés ou `A_CONFIRMER`. |
| `caracteristiques` | Objet clé/valeur limité aux informations sourcées. La propriété `composition_exemple` conserve le caractère indicatif de la composition. Les clés absentes correspondent à des informations non documentées. |
| `prix_fcfa` | Nombre sourcé, `SUR_DEVIS` si une source le dit explicitement, ou `A_CONFIRMER`. |
| `disponibilite` | Disponibilité documentée, ou `A_CONFIRMER`. |
| `images` | Tableau de chemins existants. Les entrées actuelles pointent vers les affiches originales hors du dépôt. L’affiche des six kits est référencée par les entrées correspondantes, sans duplication de fichier. |
| `sources` | Tableau d’objets indiquant le `chemin` du fichier ou l’URL de la source, la `zone` à consulter et les `champs` qu’elle documente. |
| `statut` | `trouve` pour une entrée documentée et prête à valider, ou `a_confirmer` si des informations nécessaires à la vente ou à l’identification restent en attente. |
