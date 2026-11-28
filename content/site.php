<?php

declare(strict_types=1);

$illustration = 'Visuel d’illustration';
$photos = [
    'hero' => [
        'src' => 'assets/images/hero.webp', 'width' => 1100, 'height' => 733,
        'alt' => 'Deux personnes échangent sur un stand de promotion aux tons violets.', 'note' => $illustration,
    ],
    'promotion' => [
        'src' => 'assets/images/promotion.webp', 'width' => 720, 'height' => 900,
        'alt' => 'Une animatrice présente une bouteille à une cliente sur un stand de dégustation.', 'note' => $illustration,
    ],
    'animation' => [
        'src' => 'assets/images/animation.webp', 'width' => 720, 'height' => 900,
        'alt' => 'Deux animatrices accueillent les visiteurs près d’un rayon de produits.', 'note' => $illustration,
    ],
    'evenement' => [
        'src' => 'assets/images/evenement.webp', 'width' => 720, 'height' => 900,
        'alt' => 'Un technicien règle la lumière devant une scène et des tables.', 'note' => $illustration,
    ],
    'the-bamako' => [
        'src' => 'assets/images/the-bamako.webp', 'width' => 1040, 'height' => 650,
        'alt' => 'Une personne verse du thé dans un verre sur un stand de dégustation.', 'note' => $illustration,
    ],
];

return [
    'name' => 'Celebrity House Mali',
    'brand' => ['CELEBRITY HOUSE', 'MALI'],
    'city' => 'Bamako',
    'country' => 'Mali',
    'year' => 2026,
    'whatsapp' => '22378888865',
    'whatsappDisplay' => '+223 78 88 88 65',
    'email' => 'celebrityhousemali@gmail.com',
    'facebook' => 'https://www.facebook.com/celebrityhousemali',
    'instagram' => 'https://www.instagram.com/celebrity_house_mali',
    'hours' => null,
    'seo' => [
        'title' => 'Celebrity House Mali | Promotion et événementiel à Bamako',
        'description' => 'Celebrity House Mali, agence de promotion de produits, d’animation commerciale et d’événementiel à Bamako.',
        // URL publique de la racine du site et image de partage, une fois validées.
        'baseUrl' => null,
        'image' => null,
        'imageAlt' => null,
    ],
    'nav' => [
        'accueil' => 'Accueil',
        'services' => 'Services',
        'realisations' => 'Réalisations',
        'a-propos' => 'À propos',
        'actualites' => 'Actualités',
        'contact' => 'Contact',
    ],
    'hero' => [
        'label' => 'Promotion · Animation · Événementiel',
        'title' => 'Faites rayonner',
        'accent' => 'vos idées.',
        'description' => 'À Bamako, Celebrity House Mali accompagne les marques qui veulent faire découvrir leurs produits, animer leurs points de vente ou donner vie à un événement.',
        'primary' => 'Présenter mon projet',
        'secondary' => 'Découvrir nos réalisations',
        'card' => 'Des idées qui rencontrent leur public.',
        'image' => $photos['hero'],
    ],
    'marquee' => ['Promotion', 'Animation commerciale', 'Événementiel', 'Activation de marque', 'Bamako'],
    // TODO: à valider — présentation, offres, tags et étendue de chaque prestation.
    'about' => [
        'label' => 'L’agence',
        'title' => 'Nous créons des occasions de rencontre entre les marques et leur public, sur le terrain.',
        'description' => 'À Bamako, notre approche part d’une question simple : où et comment le public pourra-t-il découvrir votre marque ? Selon le projet, cette rencontre prend la forme d’une promotion, d’une animation commerciale ou d’un événement.',
    ],
    'servicesHeading' => [
        'label' => 'Nos métiers',
        'title' => 'Ce que nous faisons',
        'description' => 'Trois façons de faire connaître votre marque et d’engager la conversation avec votre public.',
    ],
    'services' => [
        'promotion' => [
            'title' => 'Promotion de produits',
            'description' => 'Faire connaître un produit et créer des occasions de le découvrir ou de l’essayer.',
            'tags' => ['Présentation', 'Démonstration', 'Sensibilisation'],
            'icon' => 'megaphone',
            'image' => $photos['promotion'],
        ],
        'animation' => [
            'title' => 'Animation commerciale',
            'description' => 'Donner de la visibilité à une offre et engager la conversation en point de vente ou lors d’une opération terrain.',
            'tags' => ['Point de vente', 'Activation de marque', 'Équipe terrain'],
            'icon' => 'people',
            'image' => $photos['animation'],
        ],
        'evenement' => [
            'title' => 'Événementiel',
            'description' => 'Préparer le format, l’animation et la communication de votre événement selon le public attendu.',
            'tags' => ['Lancement', 'Animation', 'Coordination'],
            'icon' => 'spark',
            'image' => $photos['evenement'],
        ],
    ],
    // TODO: à valider — confirmer les étapes, la coordination et le livrable de bilan.
    'processHeading' => [
        'label' => 'Notre méthode',
        'title' => 'Du brief au terrain',
        'description' => 'Quatre étapes pour préparer l’action et faire le point ensemble.',
    ],
    'process' => [
        ['title' => 'Écoute', 'description' => 'Nous échangeons sur votre objectif, votre public, le lieu et le calendrier. Cet échange pose les bases du projet.'],
        ['title' => 'Conception', 'description' => 'Nous définissons avec vous le format, les messages et les moyens adaptés à l’action envisagée.'],
        ['title' => 'Mise en œuvre', 'description' => 'Nous préparons l’intervention et coordonnons son déroulement selon le périmètre convenu.'],
        ['title' => 'Bilan', 'description' => 'Nous revenons sur le déroulement, les retours recueillis et les ajustements à envisager pour la suite.'],
    ],
    // TODO: à valider — faire relire la formulation des valeurs par l’agence.
    'valuesHeading' => ['label' => 'Nos valeurs', 'title' => 'Pourquoi nous choisir ?'],
    'values' => [
        ['icon' => 'pin', 'title' => 'Le sens du terrain', 'description' => 'Nous pensons chaque action à partir du lieu, du public et des conditions réelles de l’intervention.'],
        ['icon' => 'people', 'title' => 'Un échange direct', 'description' => 'Nous gardons le dialogue ouvert entre votre équipe et les personnes qui mettent le projet en œuvre.'],
        ['icon' => 'target', 'title' => 'Une idée qui se concrétise', 'description' => 'Nous cherchons un format simple à comprendre pour le public et réalisable le jour de l’opération.'],
    ],
    'workHeading' => [
        'label' => 'Réalisations',
        'title' => 'Sur le terrain',
        'description' => 'Découvrez les opérations de promotion et d’animation présentées par l’agence.',
    ],
    // TODO: à valider — confirmer le nom du commanditaire et ajouter le lien direct de la publication.
    'projects' => [
        [
            'title' => 'Promotion du thé Idéal Plus à Bamako',
            'category' => 'Opération terrain',
            'brand' => 'Thé Idéal Plus',
            'client' => null,
            'service' => 'Promotion de produits',
            'description' => 'Une opération de promotion dans les rues de Bamako, présentée sur la page Facebook de l’agence.',
            'icon' => 'megaphone',
            'image' => $photos['the-bamako'],
            'url' => null,
        ],
    ],


        'workExamples' => [
        [
            'title' => 'Faire découvrir un produit',
            'category' => 'Illustration · Promotion',
            'description' => 'Un espace de démonstration invite le public à essayer le produit et à poser ses questions.',
            'icon' => 'megaphone',
            'image' => $photos['promotion'],
        ],
        [
            'title' => 'Animer un point de vente',
            'category' => 'Illustration · Animation commerciale',
            'description' => 'Une équipe accueille les visiteurs, présente les produits et les aide à faire leur choix.',
            'icon' => 'people',
            'image' => $photos['animation'],
        ],
        [
            'title' => 'Préparer une scène',
            'category' => 'Illustration · Événementiel',
            'description' => 'L’éclairage et l’agencement préparent le lieu à accueillir le public.',
            'icon' => 'spark',
            'image' => $photos['evenement'],
        ],
    ],

    'features' => ['stats' => false, 'logos' => false, 'testimonials' => false, 'gallery' => false],
    'stats' => [],
    'logos' => [],
    'testimonials' => [],
    'gallery' => [],
    // Gabarits hors publication. Copier seulement la structure et renseigner des données approuvées ci-dessus.
    'examples' => [
        'image' => ['src' => 'assets/images/promotion.webp', 'width' => 960, 'height' => 600, 'alt' => 'Décrire précisément la photo approuvée.'],
        'stats' => ['value' => null, 'label' => 'Intitulé de l’indicateur approuvé'],
        'logos' => ['src' => 'assets/images/logo-client.webp', 'width' => 320, 'height' => 160, 'alt' => 'Nom du client autorisé'],
        'testimonials' => ['quote' => 'Verbatim approuvé', 'author' => 'Attribution autorisée'],
        'gallery' => ['src' => 'assets/images/ideal-plus-01.webp', 'width' => 1600, 'height' => 1000, 'alt' => 'Décrire précisément la photo approuvée.', 'caption' => 'Légende approuvée'],
    ],
    'proofHeading' => ['label' => 'Références', 'title' => 'Chiffres clés et clients'],
    'testimonialsHeading' => ['label' => 'Témoignages', 'title' => 'Ils parlent de leur projet'],
    'galleryHeading' => 'Galerie',
    // TODO: à valider — confirmer les délais, les éventuels déplacements et les modalités de devis.
    'faqHeading' => ['label' => 'FAQ', 'title' => 'Questions fréquentes'],
    'faq' => [
        ['question' => 'Comment démarrer un projet ?', 'answer' => 'Présentez votre besoin via le formulaire ou sur WhatsApp. Si vous les connaissez, indiquez le produit ou l’événement, le lieu et la période souhaitée.'],
        ['question' => 'Quels types d’événements accompagnez-vous ?', 'answer' => 'Vous pouvez nous contacter pour un lancement, une animation ou un autre événement lié à votre marque. Nous échangeons ensuite sur le format et les prestations adaptées.'],
        ['question' => 'Combien de temps faut-il prévoir ?', 'answer' => 'Le délai dépend du format, du lieu et des moyens à mobiliser. Indiquez la date envisagée dès le premier échange pour que nous puissions discuter de sa faisabilité.'],
        ['question' => 'Dans quelle zone intervenez-vous ?', 'answer' => 'L’agence est basée à Bamako. Pour une opération dans une autre localité, précisez le lieu afin que nous puissions étudier la demande.'],
        ['question' => 'Comment obtenir un devis ?', 'answer' => 'Décrivez l’objectif, le périmètre et le calendrier du projet. Ces éléments servent à discuter de la prestation et à préparer une proposition adaptée.'],
        ['question' => 'Quel est le meilleur moyen de vous contacter ?', 'answer' => 'Pour parler d’un projet, écrivez-nous sur WhatsApp. Vous pouvez aussi nous envoyer les détails par e-mail ou nous contacter sur Facebook.'],
    ],
        'newsHeading' => [
        'label' => 'Journal de l’agence',
        'title' => 'Actualités & événements',
        'description' => 'Les annonces, les équipes et les opérations de Celebrity House Mali à Bamako.',
    ],
    'news' => [
        [
            'date' => '2026-09-22',
            'dateLabel' => '22 septembre 2026',
            'category' => 'Animation commerciale',
            'title' => 'Les animatrices de vente de Celebrity House Mali',
            'description' => 'L’agence présente son équipe d’animatrices de vente sur sa page Facebook.',
            'image' => $photos['animation'],
            'icon' => 'people',
            'url' => 'https://www.facebook.com/celebrityhousemali/posts/pfbid0bdGcM16Tp9xyiP6sCEv6HG9aW6Y3aibKniwtMc5Xpmur9XPDpyrVx2rDVzH2waHBl',
        ],
        [
            'date' => '2026-08-12',
            'dateLabel' => '12 août 2026',
            'category' => 'Sur le terrain',
            'title' => 'Promotion du thé Idéal Plus à Bamako',
            'description' => 'Une vidéo suit l’équipe de Celebrity House Mali dans les rues de Bamako lors d’une opération de promotion du thé Idéal Plus.',
            'image' => $photos['the-bamako'],
            'icon' => 'megaphone',
            'url' => 'https://www.facebook.com/reel/1532909814655220/',
        ],
        [
            'date' => '2026-07-29',
            'dateLabel' => '29 juillet 2026',
            'category' => 'Annonce',
            'title' => 'Lancement du thé Idéal Plus',
            'description' => 'Dans la vidéo publiée le 29 juillet, l’agence annonce le lancement du thé Idéal Plus pour le samedi 1er août 2026.',
            'image' => $photos['promotion'],
            'icon' => 'megaphone',
            'url' => 'https://www.facebook.com/reel/721284724413652/',
        ],
        [
            'date' => '2026-02-02',
            'dateLabel' => '2 février 2026',
            'category' => 'Événementiel',
            'title' => 'Promotion et organisation d’événements',
            'description' => 'L’agence revient en vidéo sur deux de ses activités, la promotion et l’organisation d’événements.',
            'image' => $photos['evenement'],
            'icon' => 'spark',
            'url' => 'https://www.facebook.com/reel/927219413167305/',
        ],
        [
            'date' => '2025-12-14',
            'dateLabel' => '14 décembre 2025',
            'category' => 'Événementiel',
            'title' => 'Dîner de gala et remise de trophées',
            'description' => 'Une publication de décembre 2025 fait mention d’un dîner de gala avec remise de trophées.',
            'image' => null,
            'icon' => 'spark',
            'url' => null,
            'archive' => 'https://www.findglocal.com/ML/Bamako/100260724746899/Celebrity-House',
        ],
    ],
    'cta' => ['title' => 'Prêt à faire rayonner votre marque ?', 'button' => 'Parlons de votre projet'],
    'contact' => [
        'title' => 'Donnons vie à votre projet.',
        'description' => 'Une promotion, une animation ou un événement en préparation ? Décrivez votre besoin pour engager la discussion.',
        'place' => 'Localisation',
        'hours' => 'Horaires',
        'fields' => ['name' => 'Votre nom', 'phone' => 'Votre téléphone', 'project' => 'Votre projet', 'message' => 'Quelques détails'],
        'select' => 'Choisir un type de projet',
        'other' => 'Autre projet',
        'button' => 'Préparer mon message WhatsApp',
        'note' => 'Vous pourrez relire le message prérempli dans WhatsApp avant de l’envoyer.',
        'direct' => 'Ouvrir WhatsApp directement',
                'stepper' => [
            'label' => 'Étapes du formulaire',
            'steps' => [
                ['label' => 'Projet', 'title' => 'Parlez-nous de votre projet'],
                ['label' => 'Coordonnées', 'title' => 'Comment vous joindre ?'],
                ['label' => 'Récapitulatif', 'title' => 'Vérifiez votre demande'],
            ],
            'back' => 'Retour',
            'next' => 'Continuer',
            'finish' => 'Ouvrir dans WhatsApp',
        ],
        'errors' => [
            'name' => 'Indiquez votre nom avec au moins deux lettres.',
            'phone' => 'Saisissez un numéro de téléphone valide, par exemple +223 70 12 34 56.',
            'project' => 'Choisissez le type de projet.',
            'message' => 'Décrivez votre projet en quelques mots.',
        ],
        'prefill' => [
            'greeting' => 'Bonjour Celebrity House Mali,',
            'intro' => 'Je souhaite vous parler d’un projet.',
            'name' => 'Nom', 'phone' => 'Téléphone', 'project' => 'Type de projet', 'message' => 'Détails',
        ],
    ],
    'footer' => [
        'description' => 'Promotion de produits, animation commerciale et événementiel à Bamako.',
        'explore' => 'Explorer le site',
        'contact' => 'Nous joindre',
        'resources' => 'Infos utiles',
        'social' => 'Réseaux sociaux',
        'faq' => 'Questions fréquentes',
        'backToTop' => 'Haut de page',
        'newsletter' => [
        'title' => 'Recevoir les nouvelles de l’agence',
        'email' => 'Votre adresse e-mail',
        'button' => 'Faire la demande',
        'note' => 'Votre messagerie s’ouvre avec une demande prête à envoyer.',
        'subject' => 'Recevoir les nouvelles de Celebrity House Mali',
        ],
    ],
    // TODO: à valider — compléter l’identité de l’éditeur, le contact légal, la publication et l’hébergement.
    'legal' => [
        'title' => 'Mentions légales',
        'description' => 'Informations relatives au site Celebrity House Mali.',
        'paragraphs' => [
            'Ce site présente les activités de Celebrity House Mali à Bamako, au Mali.',
            'Le formulaire prépare un message sur votre appareil. L’envoi s’effectue lorsque vous le confirmez dans WhatsApp.',
            'Pour toute question concernant le site, contactez l’agence par e-mail ou sur WhatsApp.',
        ],
    ],
    'notFound' => [
        'title' => 'Page introuvable',
        'description' => 'La page que vous cherchez est indisponible ou a été déplacée.',
        'button' => 'Revenir à l’accueil',
    ],
    'ui' => [
        'skip' => 'Aller au contenu', 'navigation' => 'Navigation principale',
        'footerNavigation' => 'Navigation de pied de page',
        'menu' => 'Menu', 'closeMenu' => 'Fermer le menu', 'close' => 'Fermer',
        'facebook' => 'Facebook', 'facebookLink' => 'Voir la page Facebook', 'facebookPost' => 'Voir la publication Facebook',
        'instagram' => 'Instagram', 'whatsapp' => 'WhatsApp', 'email' => 'E-mail',
        'serviceCta' => 'Choisir ce service', 'marquee' => 'Les métiers de l’agence',
        'client' => 'Client', 'brand' => 'Produit', 'service' => 'Service',
        'image' => 'Image', 'viewImage' => 'Agrandir l’image', 'previous' => 'Précédent', 'next' => 'Suivant',
        'testimonial' => 'Témoignage',
    ],
];
