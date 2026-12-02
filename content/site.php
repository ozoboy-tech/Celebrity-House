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
        'baseUrl' => null,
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
        'title' => 'Promotion, animation',
        'accent' => 'et événementiel à Bamako',
        'description' => 'Faites découvrir votre produit, animez votre point de vente ou échangeons sur l’événement que vous préparez.',
        'primary' => 'Présenter mon projet',
        'secondary' => 'Découvrir nos réalisations',
        'card' => 'Des idées qui rencontrent leur public.',
        'image' => $photos['hero'],
    ],
    'marquee' => ['Promotion', 'Animation commerciale', 'Événementiel', 'Animatrices de vente', 'Activation de marque', 'Bamako'],
    // TODO: à valider — présentation, offres, tags et étendue de chaque prestation.
    'about' => [
        'label' => 'L’agence',
        'title' => 'Nous créons des occasions de rencontre entre les marques et leur public, sur le terrain.',
        'description' => 'À Bamako, notre approche part d’une question simple : où et comment le public pourra-t-il découvrir votre marque ? Selon le projet, cette rencontre prend la forme d’une promotion, d’une animation commerciale ou d’un événement.',
        // TEXTE PROVISOIRE — récit fictif à remplacer par le propriétaire.
        'provisionalIntro' => 'En 2005, à Bamako, une petite équipe issue du commerce de proximité fonde Celebrity House Mali pour rapprocher les marques de leurs publics. Les premières démonstrations en boutique donnent le ton. On y prend le temps de faire essayer un produit, d’écouter les réactions et d’ajuster la présentation. Cette attention au terrain guide aussi l’animation commerciale et l’événementiel. Pour chaque opération, l’agence choisit le format selon le lieu et le public, prépare les équipes et soigne les détails qui comptent au moment de la rencontre. La même exigence relie ainsi une dégustation en magasin, une animation en point de vente et un événement de marque.',
    ],

        'agencyProfile' => [
        'photo' => [
            'src' => 'assets/images/chm-equipe-animation-illustration.webp',
            'width' => 1672,
            'height' => 941,
            'alt' => 'Quatre animatrices disposent des verres et des plateaux sur un comptoir en plein air.',
            'caption' => 'Préparation d’un stand · Illustration générée avec des personnages fictifs',
        ],
        'facts' => [
            [
                'title' => 'L’équipe sur le terrain',
                'description' => 'Les animatrices de vente de Celebrity House Mali présentent les produits et échangent avec le public lors des opérations commerciales.',
            ],
            [
                'title' => 'Bamako et les demandes hors de la ville',
                'description' => 'L’agence est basée à Bamako. Si votre projet se déroule dans une autre localité, indiquez le lieu lors du premier échange.',
            ],
            [
                'title' => 'Votre demande de devis',
                'description' => 'Indiquez le public visé, le format, le lieu et la période du projet. Nous pourrons préciser ensemble les prestations à prévoir.',
            ],
        ],
    ],
    'servicesHeading' => [
        'label' => 'Nos métiers',
        'title' => 'Ce que nous faisons',
        'description' => 'Découvrez comment nous présentons vos produits, animons vos points de vente, préparons vos événements et mobilisons une équipe sur place.',
        'homeDescription' => 'Promotion de produits, animation commerciale, événementiel et animatrices de vente.',
    ],
    'services' => [
        'promotion' => [
            'title' => 'Promotion de produits',
            'description' => 'La promotion de produits permet au public de découvrir un produit en situation. Selon ce que vous proposez, les personnes peuvent le voir fonctionner, le manipuler ou le goûter, puis poser leurs questions directement à l’équipe.',
            'homeDescription' => 'Faites découvrir et essayer vos produits.',
            'tags' => ['Présentation', 'Démonstration', 'Sensibilisation'],
            'actions' => [
                'Définir avec vous le produit à présenter, son public et les messages à retenir.',
                'Choisir un format adapté au lieu et au produit, comme une démonstration, un essai ou une dégustation.',
                'Préparer l’équipe à montrer le produit et à expliquer son usage avec des mots simples.',
            ],
            'benefit' => 'Le public comprend plus facilement ce que le produit lui apporte lorsqu’il peut le découvrir par lui-même. Nous partons de l’usage du produit et des conditions sur place pour choisir le format de présentation.',
            'example' => [
                'text' => 'Sur Facebook, l’équipe de Celebrity House Mali indique avoir fait la promotion du thé Idéal Plus dans les rues de Bamako. Le texte de la publication est aussi consultable sur FindGlocal.',
                'sources' => [
                    ['url' => $idealPlusPublication, 'label' => 'Voir la publication sur Facebook'],
                    ['url' => $agencyPublicArchive, 'label' => 'Lire la publication archivée sur Idéal Plus'],
                ],
            ],
            'icon' => 'megaphone',
            'image' => $photos['promotion'],
        ],
        'animation' => [
            'title' => 'Animation commerciale',
            'description' => 'L’animation commerciale met une offre en avant dans un magasin ou sur un espace de vente. L’équipe attire l’attention des visiteurs, leur explique l’offre et répond à leurs questions pendant qu’ils découvrent les produits concernés.',
            'homeDescription' => 'Attirez l’attention sur votre offre en point de vente.',
            'tags' => ['Point de vente', 'Activation de marque', 'Équipe terrain'],
            'actions' => [
                'Préciser l’offre, les conditions à expliquer et le public attendu.',
                'Préparer le déroulement de l’animation selon l’espace et la circulation des visiteurs.',
                'Accueillir les visiteurs, présenter l’offre et les orienter dans le point de vente.',
            ],
            'benefit' => 'Les visiteurs voient l’offre et comprennent comment en profiter. Le format est préparé à partir de la configuration du magasin et de la façon dont les visiteurs s’y déplacent.',
            'example' => [
                'text' => 'Par exemple, accompagner une offre de rentrée en magasin avec un espace où les visiteurs peuvent découvrir les produits concernés et poser leurs questions.',
            ],
            'icon' => 'people',
            'image' => $photos['animation'],
        ],
        'evenement' => [
            'title' => 'Événementiel',
            'description' => 'L’événementiel consiste à préparer une rencontre autour d’un objectif précis, comme présenter une nouveauté ou réunir des invités. Il faut définir le format, prévoir les différents temps et préciser qui intervient à chaque moment.',
            'homeDescription' => 'Concevons et animons votre événement de marque.',
            'tags' => ['Lancement', 'Animation', 'Coordination'],
            'actions' => [
                'Clarifier l’objectif de la rencontre, le public et les contraintes du lieu.',
                'Construire avec vous le programme, de l’accueil aux temps de présentation et d’animation.',
                'Préciser les rôles et coordonner les interventions confiées à l’agence.',
            ],
            'benefit' => 'Un programme clair aide les invités et les intervenants à se repérer. Nous convenons avec vous des moments à coordonner et des responsabilités de chacun avant l’événement.',
            'example' => [
                'text' => 'Par exemple, préparer un lancement de produit qui enchaîne l’accueil des invités, une présentation et un temps d’échange.',
            ],
            'icon' => 'spark',
            'image' => $photos['evenement'],
        ],
        'animatrices' => [
            'title' => 'Animatrices de vente',
            'description' => 'Ce service mobilise des hôtesses et des animatrices pour votre événement ou votre présentation de produits. Les hôtesses accueillent et orientent les visiteurs. Les animatrices expliquent l’offre, montrent les produits et répondent aux questions du public.',
            'homeDescription' => 'Des hôtesses et animatrices pour accueillir et présenter vos produits.',
            'tags' => ['Accueil', 'Orientation', 'Présentation de produits'],
            'actions' => [
                'Définir avec vous les postes, les horaires et les tâches nécessaires sur place.',
                'Préparer l’équipe aux consignes d’accueil et aux informations essentielles sur les produits.',
                'Assurer l’accueil des invités ou la présentation des produits selon les rôles convenus.',
            ],
            'benefit' => 'Les visiteurs savent à qui s’adresser sur place. La répartition des rôles entre accueil et présentation permet à chaque membre de l’équipe de se concentrer sur sa mission.',
            'example' => [
                'text' => 'Par exemple, sur un salon, des hôtesses accueillent les visiteurs à l’entrée et des animatrices présentent les produits sur le stand.',
            ],
            'reference' => ['url' => $agencyPublicArchive, 'label' => 'Voir la publication qui présente l’équipe d’animatrices'],
            'icon' => 'people',
            'image' => null,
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
            'image' => $photos['the-bamako'],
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
            'projectSlug' => 'the-ideal-plus-bamako',
            'image' => $photos['the-bamako'],
            'icon' => 'megaphone',
            'url' => $idealPlusPublication,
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
            'archive' => $agencyPublicArchive,
        ],
    ],
    'cta' => ['title' => 'Prêt à faire rayonner votre marque ?', 'button' => 'Parlons de votre projet'],
    'contact' => [
        'title' => 'Préparer mon message WhatsApp',
        'description' => 'Décrivez votre projet, relisez le récapitulatif, puis ouvrez WhatsApp pour envoyer votre message à l’agence.',
        'place' => 'Localisation',
        'hours' => 'Horaires',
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
        'note' => 'Vous pourrez relire le message prérempli dans WhatsApp avant de l’envoyer.',
        'privacyNotice' => 'À l’ouverture du brouillon, votre nom, votre numéro facultatif et votre brief sont transmis à WhatsApp dans le lien. L’agence reçoit le message lorsque vous l’envoyez.',
        'direct' => 'Ouvrir WhatsApp directement',
                'stepper' => [
            'label' => 'Étapes du formulaire',
            'steps' => [
                ['label' => 'Projet', 'title' => 'Parlez-nous de votre projet'],
                ['label' => 'Coordonnées', 'title' => 'Qui nous contacte ?'],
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
                'Le formulaire utilise votre nom, votre numéro de rappel facultatif et votre brief, avec le type de projet et les précisions que vous renseignez. Ces informations servent à répondre à votre demande et à préparer les échanges sur la prestation.',
                'Le navigateur assemble le message sur votre appareil. Le formulaire ne transmet pas ces champs au serveur du site.',
            ],
            'Passage par WhatsApp et accès aux échanges' => [
                'À l’ouverture du brouillon, les champs sont placés dans le lien transmis à WhatsApp. Vous pouvez relire et modifier le message avant de l’envoyer. WhatsApp traite les informations selon ses propres conditions.',
                'Les personnes de l’agence qui répondent aux demandes accèdent aux messages envoyés sur ses canaux de contact.',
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
