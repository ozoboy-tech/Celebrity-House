<?php

declare(strict_types=1);

$illustration = 'Visuel d’illustration';
$agencyPublicArchive = 'https://www.findglocal.com/ML/Bamako/100260724746899/Celebrity-House';
$idealPlusPublication = 'https://www.facebook.com/reel/1532909814655220/';
$photos = [
    'hero' => [
      'src' => 'assets/images/hero-batouly.webp', 'width' => 1672, 'height' => 941,
      'alt' => 'Fatoumata Batouly Niane en tenue traditionnelle blanche et dorée.',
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
        'src' => 'assets/images/chm-ideal-plus-couverture-illustration.webp',
        'width' => 1672,
        'height' => 941,
        'alt' => 'Deux animatrices servent du thé à des visiteurs sur un stand en plein air.',
        'note' => 'Illustration générée',
    ],
];

$site = [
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
        // URL publique complète, sous-dossier inclus le cas échéant.
        'baseUrl' => defined('SITE_BUILD_PUBLIC_URL') ? SITE_BUILD_PUBLIC_URL : null,
        'image' => 'assets/images/chm-ideal-plus-couverture-illustration.png',
        'imageAlt' => $photos['the-bamako']['alt'] . ' (illustration)',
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
        'label' => 'Celebrity House Mali',
        'title' => 'Promotion, animation commerciale',
        'accent' => 'et événementiel à Bamako',
        'description' => 'Vous souhaitez faire découvrir un produit, animer votre point de vente ou préparer un événement ? Parlons de votre projet et voyons comment notre équipe peut vous accompagner sur le terrain.',
        'primary' => 'Présenter mon projet',
        'secondary' => 'Découvrir nos réalisations',
        'card' => 'Des idées qui rencontrent leur public.',
        'image' => $photos['hero'],
    ],
    'marquee' => ['Promotion', 'Animation commerciale', 'Événementiel', 'Animatrices de vente', 'Activation de marque', 'Bamako'],
    'about' => require __DIR__ . '/agence.php',
    'team' => require __DIR__ . '/equipe.php',
    'agencyProfile' => [
        'facts' => [
            [
                'title' => 'Notre équipe sur le terrain',
                'description' => 'Lors d’une animation commerciale, nos animatrices présentent vos produits, montrent comment les utiliser et prennent le temps de répondre aux questions du public.',
            ],
            [
                'title' => 'À Bamako et en dehors de la ville',
                'description' => 'Notre agence est basée à Bamako. Si votre projet se déroule dans une autre ville ou localité, indiquez-nous le lieu dès le premier échange pour que nous puissions étudier votre demande.',
            ],
            [
                'title' => 'Demander un devis',
                'description' => 'Dites-nous qui vous souhaitez toucher, quel format vous envisagez, où le projet se déroulera et à quelle période. Nous préciserons ensemble les prestations à prévoir pour préparer votre devis.',
            ],
        ],
    ],
    'servicesHeading' => [
        'label' => 'Nos métiers',
        'description' => 'Découvrez comment notre équipe vous accompagne sur le terrain pour faire découvrir vos produits, animer vos points de vente et préparer vos événements.',
    ],
    'services' => [
        'promotion' => [
            'title' => 'Promotion de produits',
            'description' => 'Faites découvrir votre produit en donnant au public l’occasion de le voir en action, de l’essayer ou de le goûter. Sur place, notre équipe explique comment il s’utilise et répond aux questions.',
            'homeDescription' => 'Faites découvrir et essayer vos produits.',
            'tags' => ['Présentation', 'Démonstration', 'Sensibilisation'],
            'actions' => [
                'Nous définissons avec vous le public à toucher et ce que vous souhaitez qu’il retienne du produit.',
                'Nous choisissons le format qui convient au produit et au lieu, qu’il s’agisse d’une démonstration, d’un essai ou d’une dégustation.',
                'Nous préparons notre équipe à présenter le produit avec des mots simples et à échanger avec le public.',
            ],
            'benefit' => 'En découvrant le produit par eux-mêmes, vos futurs clients comprennent plus facilement à quoi il sert et ce qu’il peut leur apporter. Leurs questions et leurs réactions vous aident aussi à voir ce qui suscite leur intérêt.',
            'example' => [
                'title' => 'Sur le terrain à Bamako',
                'text' => 'Notre équipe a fait découvrir le thé Idéal Plus dans les rues de Bamako, en allant directement à la rencontre du public.',
                'sources' => [
                    ['url' => $idealPlusPublication, 'label' => 'Voir la publication sur Facebook'],
                    ['url' => $agencyPublicArchive, 'label' => 'Lire la publication archivée sur FindGlocal'],
                ],
            ],
            'relatedProjects' => ['dairy-campagne-tour-mali-2025', 'ramadan-janus-cowmilk'],
            'icon' => 'megaphone',
            'image' => $photos['promotion'],
        ],
        'animation' => [
            'title' => 'Animation commerciale',
            'description' => 'Vous avez une offre à mettre en avant en magasin ? Notre équipe va à la rencontre de vos visiteurs, leur présente les produits concernés et leur explique comment profiter de l’offre.',
            'homeDescription' => 'Attirez l’attention sur votre offre en point de vente.',
            'tags' => ['Point de vente', 'Activation de marque', 'Équipe terrain'],
            'actions' => [
                'Nous faisons le point avec vous sur l’offre, ses conditions et les clients que vous souhaitez toucher.',
                'Nous préparons l’animation en tenant compte de l’espace disponible et du parcours des visiteurs dans le magasin.',
                'Sur place, nous accueillons les visiteurs, répondons à leurs questions et les guidons vers les produits concernés.',
            ],
            'benefit' => 'Votre offre est plus facile à repérer et à comprendre. Les visiteurs peuvent poser leurs questions sur place et trouver rapidement les produits qui les intéressent.',
            'example' => [
                'title' => 'Une idée d’animation',
                'text' => 'Pour une offre de rentrée, nous pouvons aménager un espace en magasin où les familles découvrent les produits concernés et échangent avec notre équipe avant de faire leurs achats.',
            ],
            'icon' => 'people',
            'image' => $photos['animation'],
        ],
        'evenement' => [
            'title' => 'Événementiel',
            'description' => 'Vous lancez un produit ou vous souhaitez réunir des invités ? Nous préparons avec vous un événement adapté à votre objectif, à votre public et au lieu qui vous accueille.',
            'homeDescription' => 'Concevons et animons votre événement de marque.',
            'tags' => ['Lancement', 'Animation', 'Coordination'],
            'actions' => [
                'Nous échangeons avec vous sur le but de la rencontre, les personnes que vous souhaitez inviter et les possibilités qu’offre le lieu.',
                'Nous construisons ensemble le programme, de l’accueil des invités aux présentations et aux animations.',
                'Avant le jour J, nous définissons qui intervient et à quel moment. Sur place, nous coordonnons les interventions que vous nous confiez.',
            ],
            'benefit' => 'Les invités savent à quoi s’attendre et chaque intervenant sait quand prendre le relais. Le jour J, vous pouvez consacrer plus de temps à vos invités.',
            'example' => [
                'title' => 'Une idée d’événement',
                'text' => 'Pour un lancement de produit, nous pouvons prévoir un accueil des invités, une présentation avec démonstration, puis un temps d’échange pour répondre à leurs questions.',
            ],
            'icon' => 'spark',
            'image' => $photos['evenement'],
        ],
        'animatrices' => [
            'title' => 'Animatrices de vente',
            'description' => 'Pour un salon, un événement ou une présentation de produits, nous mobilisons une équipe sur place. Nos hôtesses accueillent et orientent vos visiteurs. Nos animatrices leur font découvrir vos produits, leur présentent votre offre et répondent à leurs questions.',
            'homeDescription' => 'Des hôtesses et animatrices pour accueillir et présenter vos produits.',
            'tags' => ['Accueil', 'Orientation', 'Présentation de produits'],
            'actions' => [
                'Nous définissons avec vous les postes à couvrir, les horaires et le rôle de chacune.',
                'Avant le jour J, nous préparons l’équipe aux consignes d’accueil et à la présentation de vos produits.',
                'Sur place, chacune prend en charge la mission convenue, de l’accueil des invités à la démonstration sur le stand.',
            ],
            'benefit' => 'Vos visiteurs savent où aller et à qui poser leurs questions. Pendant que les hôtesses accueillent les nouveaux arrivants, les animatrices peuvent prendre le temps d’échanger avec les personnes intéressées par vos produits.',
            'example' => [
                'title' => 'Un exemple sur un salon',
                'text' => 'À l’entrée, les hôtesses accueillent les visiteurs et les orientent vers votre stand. Sur le stand, les animatrices présentent vos produits, montrent comment ils s’utilisent et répondent aux questions.',
            ],
            'reference' => ['url' => $agencyPublicArchive, 'label' => 'Découvrir notre équipe d’animatrices'],
            'icon' => 'people',
            'image' => null,
        ],
    ],
    'processHeading' => [
        'label' => 'Notre méthode',
        'title' => 'Du brief au terrain',
        'description' => 'De notre premier échange au bilan, voici comment nous travaillons avec vous.',
    ],
    'process' => [
        ['title' => 'Écoute', 'description' => 'Vous nous parlez de votre projet, du public que vous souhaitez toucher, du lieu et des dates envisagées. Ensemble, nous précisons ce que vous voulez obtenir.'],
        ['title' => 'Conception', 'description' => 'Nous choisissons avec vous le format de l’animation ou de l’événement, le message à faire passer et les moyens à prévoir.'],
        ['title' => 'Mise en œuvre', 'description' => 'Nous préparons l’intervention avec les équipes et coordonnons sur le terrain ce que nous avons convenu ensemble.'],
        ['title' => 'Bilan', 'description' => 'Après l’opération, nous faisons le point avec vous sur ce qui a bien fonctionné, les retours du public et ce que nous pourrions ajuster la prochaine fois.'],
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
    'projects' => [
        'the-ideal-plus-bamako' => [
            'title' => 'Promotion du thé Idéal Plus à Bamako',
            'category' => 'Opération terrain',
            'brand' => 'Thé Idéal Plus',
            'client' => null,
            'serviceKey' => 'promotion',
            'description' => 'Une opération de promotion du thé Idéal Plus dans les rues de Bamako.',
            'story' => 'Dans la vidéo publiée par Celebrity House Mali, on suit l’équipe sur le terrain pendant l’opération de promotion.',
            'icon' => 'megaphone',
            'image' => [
                'src' => 'assets/images/realisations/ideal-plus-promotion.webp',
                'width' => 1080,
                'height' => 607,
                'alt' => 'Une femme tient un sac Idéal Plus devant un congélateur ouvert.',
            ],
            'videoPreview' => $photos['the-bamako'],
            'galleryTitle' => 'Visuels de dégustation',
            'gallery' => [
                [
                    'src' => 'assets/images/chm-ideal-plus-service-the-illustration.webp',
                    'width' => 1536,
                    'height' => 1024,
                    'alt' => 'Une théière métallique verse du thé dans un verre posé sur un plateau.',
                    'caption' => '',
                ],
                [
                    'src' => 'assets/images/chm-ideal-plus-stand-illustration.webp',
                    'width' => 1536,
                    'height' => 1024,
                    'alt' => 'Une animatrice échange avec une visiteuse qui tient un verre de thé.',
                    'caption' => '',
                ],
            ],
            'video' => null,
            'approvedMedia' => ['photos' => [], 'video' => null],
            'contactMessage' => 'Je souhaite une prestation similaire à la promotion du thé Idéal Plus à Bamako.',
            'url' => $idealPlusPublication,
        ],
        ...require __DIR__ . '/realisations.php',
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

    'features' => ['stats' => false, 'logos' => false, 'testimonials' => false, 'gallery' => false, 'team' => false],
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
    // Réserver le champ image à un visuel validé pour la publication concernée.
    'news' => [
        [
            'date' => '2026-09-22',
            'dateLabel' => '22 septembre 2026',
            'category' => 'Animation commerciale',
            'title' => 'Les animatrices de vente de Celebrity House Mali',
            'description' => 'L’agence présente son équipe d’animatrices de vente sur sa page Facebook.',
            'image' => null,
            'url' => 'https://www.facebook.com/celebrityhousemali/posts/pfbid0bdGcM16Tp9xyiP6sCEv6HG9aW6Y3aibKniwtMc5Xpmur9XPDpyrVx2rDVzH2waHBl',
        ],
        [
            'date' => '2026-08-12',
            'dateLabel' => '12 août 2026',
            'category' => 'Sur le terrain',
            'title' => 'Promotion du thé Idéal Plus à Bamako',
            'description' => 'Une vidéo suit l’équipe de Celebrity House Mali dans les rues de Bamako lors d’une opération de promotion du thé Idéal Plus.',
            'projectSlug' => 'the-ideal-plus-bamako',
            'image' => null,
            'url' => $idealPlusPublication,
        ],
        [
            'date' => '2026-07-29',
            'dateLabel' => '29 juillet 2026',
            'category' => 'Annonce',
            'title' => 'Lancement du thé Idéal Plus',
            'description' => 'Dans la vidéo publiée le 29 juillet, l’agence annonce le lancement du thé Idéal Plus pour le samedi 1er août 2026.',
            'image' => null,
            'url' => 'https://www.facebook.com/reel/721284724413652/',
        ],
        [
            'date' => '2026-02-02',
            'dateLabel' => '2 février 2026',
            'category' => 'Événementiel',
            'title' => 'Promotion et organisation d’événements',
            'description' => 'L’agence revient en vidéo sur deux de ses activités, la promotion et l’organisation d’événements.',
            'image' => null,
            'url' => 'https://www.facebook.com/reel/927219413167305/',
        ],
        [
            'date' => '2025-12-14',
            'dateLabel' => '14 décembre 2025',
            'category' => 'Événementiel',
            'title' => 'Dîner de gala et remise de trophées',
            'description' => 'Une publication de décembre 2025 fait mention d’un dîner de gala avec remise de trophées.',
            'image' => null,
            'url' => null,
            'archive' => $agencyPublicArchive,
        ],
    ],
    'cta' => ['title' => 'Prêt à faire rayonner votre marque ?', 'button' => 'Parlons de votre projet'],
    'contact' => [
        'title' => 'Contact',
        'description' => 'Décrivez votre projet, relisez le récapitulatif, puis ouvrez WhatsApp pour envoyer votre message à l’agence.',
        'fields' => [
            'name' => 'Votre nom',
            'phone' => 'Numéro de rappel (facultatif)',
            'project' => 'Votre projet',
            'message' => 'Quelques détails',
            'event_date' => 'Date envisagée',
            'event_location' => 'Lieu',
            'event_guests' => 'Nombre d’invités',
        ],
        'select' => 'Choisir un type de projet',
        'other' => 'Autre projet',
        'button' => 'Préparer mon message WhatsApp',
        'privacyNotice' => 'L’ouverture du brouillon transmet vos réponses à WhatsApp. L’agence reçoit le message après votre envoi.',
        'direct' => 'Ouvrir WhatsApp directement',
                'stepper' => [
            'label' => 'Étapes du formulaire',
            'steps' => [
                ['label' => 'Projet', 'title' => 'Décrivez votre projet'],
                ['label' => 'Coordonnées', 'title' => 'Vos coordonnées'],
                ['label' => 'Récapitulatif', 'title' => 'Vérifiez votre demande'],
            ],
            'back' => 'Retour',
            'next' => 'Suivant',
            'finish' => 'Ouvrir dans WhatsApp',
        ],
        'errors' => [
            'name' => 'Indiquez votre nom avec au moins deux lettres.',
            'phone' => 'Saisissez un numéro de téléphone valide, par exemple +223 70 12 34 56.',
            'project' => 'Choisissez le type de projet.',
            'message' => 'Décrivez votre projet en quelques mots.',
            'event_date' => 'Saisissez une date valide.',
            'event_location' => 'Indiquez un lieu de 120 caractères maximum.',
            'event_guests' => 'Saisissez un nombre entier supérieur à zéro.',
        ],
        'prefill' => [
            'greeting' => 'Bonjour Celebrity House Mali,',
            'intro' => 'Je souhaite vous parler d’un projet.',
            'name' => 'Nom',
            'phone' => 'Numéro de rappel',
            'project' => 'Type de projet',
            'message' => 'Détails',
            'event_date' => 'Date envisagée',
            'event_location' => 'Lieu',
            'event_guests' => 'Nombre d’invités',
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
        'projectCta' => 'Votre projet à Bamako',
    ],
    // TODO: à valider — compléter l’identité de l’éditeur, le contact légal, la publication et l’hébergement.
    'legal' => [
        'title' => 'Mentions légales',
        'description' => 'Informations relatives au site Celebrity House Mali.',
        'sections' => [
            'Identité légale de l’éditeur' => [
                'Nom ou raison sociale' => '',
                'Forme juridique' => '',
            ],
            'Coordonnées professionnelles' => [
                'Téléphone' => '+223 78 88 88 65',
                'E-mail' => 'celebrityhousemali@gmail.com',
            ],
            'Siège' => ['Adresse complète' => ''],
            'Immatriculation et capital selon le statut' => [
                'Registre et numéro d’immatriculation' => '',
                'Capital social' => '',
            ],
            'Publication' => [
                'Directeur ou codirecteur de publication' => '',
                'Responsable de la rédaction, le cas échéant' => '',
            ],
            'Hébergement' => [
                'Nom ou raison sociale' => '',
                'Adresse' => '',
                'Téléphone' => '',
                'Pays d’hébergement' => '',
            ],
        ],
    ],
    'privacy' => [
        'title' => 'Politique de confidentialité',
        'description' => 'Utilisation des données pour les demandes adressées à Celebrity House Mali.',
        'retention' => '',
        'sections' => [
            'Données et usage' => [
                'Le formulaire de contact utilise votre nom, votre numéro de rappel facultatif et votre brief, avec le type de projet et les précisions que vous renseignez. Ces informations servent à répondre à votre demande et à préparer les échanges sur la prestation.',
                'Le navigateur assemble le message de contact sur votre appareil avant l’ouverture de WhatsApp.',
            ],
            'Passage par WhatsApp et accès aux échanges' => [
                'À l’ouverture du brouillon, les champs sont placés dans le lien transmis à WhatsApp. Vous pouvez relire et modifier le message avant de l’envoyer. WhatsApp traite les informations selon ses propres conditions.',
                'Les personnes de l’agence qui répondent aux demandes accèdent aux messages envoyés sur ses canaux de contact.',
            ],
            'Demandes et commandes Solar House' => [
                'Quand vous validez un panier Solar House, le serveur enregistre le nom, le téléphone, la ville, l’adresse, l’e-mail si vous l’indiquez et les détails du panier. Ces informations servent à traiter la demande, préparer la livraison et suivre la commande.',
                'L’équipe accède aux dossiers dans l’administration de la boutique. Le navigateur conserve les références et quantités de votre panier pour vous permettre de le retrouver.',
            ],
            'Conservation' => [
                'La durée de conservation des échanges par l’agence reste à préciser.',
            ],
            'Mesure d’audience' => [
                'Le site émet des événements techniques dans le navigateur, sans le nom, le numéro ni le texte du brief. Aucun outil de mesure d’audience ne reçoit actuellement ces événements.',
            ],
            'Contact' => [
                'Pour une question sur vos données ou une demande concernant vos échanges, contactez l’agence aux coordonnées ci-dessous.',
            ],
        ],
    ],
    'terms' => [
        'title' => 'Conditions d’utilisation',
        'description' => 'Usage des contenus et des liens du site Celebrity House Mali.',
        'sections' => [
            'Contenus et crédits' => [
                'Les textes et visuels présentent les activités de l’agence. Pour réutiliser un contenu, contactez l’agence afin de vérifier les autorisations et les crédits applicables.',
                'Les visuels portant la mention « Illustration » sont des images générées de scènes fictives. Les publications externes restent attribuées à leurs auteurs.',
            ],
            'Liens externes' => [
                'Les liens vers WhatsApp, Facebook et Instagram ouvrent des services externes qui appliquent leurs propres conditions. Les vidéos externes sont accessibles après une action de votre part.',
            ],
            'Demande de contact' => [
                'Le formulaire prépare une prise de contact. Son utilisation ne confirme ni réservation ni commande. Le périmètre, le prix et les conditions de la prestation sont convenus dans un devis ou un contrat.',
            ],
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

foreach ($site['projects'] as $project) {
    array_push($site['gallery'], ...$project['gallery']);
}

return $site;
