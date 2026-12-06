<?php

declare(strict_types=1);

return [
    'camera' => [
        'name' => 'Kit solaire caméra',
        'subtitle' => 'Sécurité et surveillance autonome',
        'description' => 'Surveillez une maison, un commerce ou un chantier avec une caméra alimentée par son propre panneau solaire.',
        'power' => ['min' => 10, 'max' => 30, 'indicative' => true, 'custom' => false],
        'estimate' => ['min' => 45000, 'max' => 95000, 'openEnded' => false],
        'quoteOnly' => false,
        'uses' => [
            'Surveillance d’une maison, d’un chantier, d’une boutique ou d’un entrepôt.',
            'Vision nocturne, détection de mouvement et suivi sur téléphone.',
        ],
        'limits' => [
            'La puissance indicative concerne le panneau qui alimente la caméra.',
            'La version 4G nécessite une carte SIM avec un forfait de données actif.',
            'Le panneau doit être placé dans un emplacement dégagé et bien ensoleillé.',
        ],
        'equipment' => [
            'Une caméra orientable motorisée, WiFi ou 4G, avec batterie lithium intégrée.',
            'Un mini panneau solaire avec son câble de liaison.',
            'Un support mural, des vis et des chevilles.',
        ],
        'options' => [
            'Carte microSD de 64 ou 128 Go.',
            'Version 4G avec carte SIM ou panneau solaire déporté de plus grande taille.',
        ],
    ],
    'menage' => [
        'name' => 'Kit solaire ménage',
        'subtitle' => 'L’éclairage et les appareils du quotidien',
        'description' => 'Alimentez l’éclairage et les appareils essentiels du foyer avec une configuration adaptée à votre consommation.',
        'power' => ['min' => 500, 'max' => 2000, 'indicative' => false, 'custom' => false],
        'estimate' => ['min' => 250000, 'max' => 850000, 'openEnded' => false],
        'quoteOnly' => false,
        'uses' => [
            'Éclairage LED des pièces de la maison.',
            'Télévision, ventilateur et recharge de téléphones.',
            'Petit réfrigérateur selon la puissance et la batterie choisies.',
        ],
        'limits' => [
            'Les appareils très énergivores exigent une configuration plus puissante.',
            'Le fonctionnement nocturne d’un réfrigérateur dépend de la capacité de la batterie et de la consommation réelle.',
        ],
        'equipment' => [
            'Deux à quatre panneaux solaires, selon le pack.',
            'Un onduleur ou régulateur solaire.',
            'Une à deux batteries gel ou lithium.',
            'Quatre à huit ampoules LED, avec câblage et accessoires de pose.',
        ],
        'options' => ['Batterie supplémentaire, ventilateur, téléviseur basse consommation ou installation à domicile.'],
    ],
    'ecole' => [
        'name' => 'Kit solaire école',
        'subtitle' => 'Des salles de classe équipées',
        'description' => 'Éclairez les espaces scolaires et alimentez les équipements utilisés en classe.',
        'power' => ['min' => 2000, 'max' => 5000, 'indicative' => false, 'custom' => false],
        'estimate' => ['min' => 950000, 'max' => 2400000, 'openEnded' => false],
        'quoteOnly' => false,
        'uses' => [
            'Éclairage des salles de classe et de la cour.',
            'Ordinateurs, vidéoprojecteur et imprimante.',
            'Ventilateurs et recharge de téléphones.',
        ],
        'limits' => [
            'La climatisation de plusieurs salles nécessite une étude de charge et une configuration plus puissante.',
            'L’usage simultané des appareils dépend de la puissance de pointe de l’onduleur.',
        ],
        'equipment' => [
            'Quatre à dix panneaux solaires.',
            'Un onduleur hybride de 2 à 5 kVA.',
            'Deux à quatre batteries ou un rack lithium.',
            'Un coffret de protection AC/DC et le câblage.',
        ],
        'options' => ['Extension du parc informatique, autonomie renforcée en soirée ou maintenance préventive.'],
    ],
    'centre-de-sante' => [
        'name' => 'Kit solaire centre de santé',
        'subtitle' => 'Une alimentation adaptée aux équipements du centre',
        'description' => 'Alimentez l’éclairage et les équipements courants d’un centre de santé, selon une configuration étudiée pour le site.',
        'power' => ['min' => 3000, 'max' => 10000, 'indicative' => false, 'custom' => false],
        'estimate' => ['min' => 1600000, 'max' => 4800000, 'openEnded' => false],
        'quoteOnly' => false,
        'uses' => [
            'Éclairage des salles de soins, de la maternité et des espaces de garde.',
            'Ordinateurs, ventilateurs et appareils médicaux compatibles avec la configuration retenue.',
            'Alimentation d’un réfrigérateur médical après validation de l’installation pour la chaîne du froid.',
        ],
        'limits' => [
            'Les équipements médicaux lourds et les usages critiques nécessitent une étude de charge.',
            'La chaîne du froid dépend du dimensionnement des batteries et du dispositif de secours retenu.',
        ],
        'equipment' => [
            'Six à vingt panneaux solaires.',
            'Un onduleur hybride de 3 à 10 kVA.',
            'Un parc de batteries au gel ou lithium LiFePO₄.',
            'Une armoire de protection, un parafoudre et le câblage.',
        ],
        'options' => ['Réfrigérateur médical, parc de batteries supplémentaire ou bascule vers un groupe électrogène.'],
    ],
    'entreprise' => [
        'name' => 'Kit solaire entreprise',
        'subtitle' => 'Une alimentation évolutive pour les professionnels',
        'description' => 'Dimensionnez une installation pour vos bureaux, vos locaux commerciaux ou vos équipements professionnels.',
        'power' => ['min' => 5000, 'max' => 50000, 'indicative' => false, 'custom' => false],
        'estimate' => ['min' => 2800000, 'max' => 22000000, 'openEnded' => true],
        'quoteOnly' => false,
        'uses' => [
            'Éclairage des bureaux et locaux commerciaux.',
            'Ordinateurs, serveurs, réseau et imprimantes.',
            'Climatisation et machines, selon l’étude de charge.',
        ],
        'limits' => [
            'Les fortes puissances, les moteurs triphasés et les machines industrielles nécessitent une étude sur site.',
            'L’installation dépend de la surface et de la structure disponibles pour les panneaux.',
        ],
        'equipment' => [
            'Dix à quatre-vingt-dix panneaux solaires, selon la configuration.',
            'Un ou plusieurs onduleurs hybrides ou triphasés.',
            'Un rack de batteries lithium ou un banc de batteries stationnaires.',
            'Un tableau de protection AC/DC et la mise à la terre.',
        ],
        'options' => ['Suivi à distance, extension modulaire, passage en triphasé ou maintenance sur site.'],
    ],
    'agricole-rural' => [
        'name' => 'Kit solaire agricole / rural',
        'subtitle' => 'Pompage, irrigation et éclairage rural',
        'description' => 'Choisissez une installation dimensionnée pour le débit d’eau, la profondeur du forage et les besoins du site.',
        'power' => ['min' => 1500, 'max' => 15000, 'indicative' => true, 'custom' => true],
        'estimate' => ['min' => 750000, 'max' => 6500000, 'openEnded' => true],
        'quoteOnly' => true,
        'uses' => [
            'Pompage d’eau depuis un puits ou un forage.',
            'Irrigation des cultures et alimentation d’équipements agricoles.',
            'Éclairage sur un site rural.',
        ],
        'limits' => [
            'La configuration dépend de la profondeur de captage, du débit et du volume d’eau demandé.',
            'Le pompage de nuit nécessite une batterie dédiée. Le stockage d’eau peut être étudié pour un usage après le coucher du soleil.',
        ],
        'equipment' => [
            'Un champ de panneaux dimensionné pour la pompe.',
            'Un contrôleur de pompage solaire MPPT.',
            'Une pompe immergée ou de surface selon le site.',
            'Une structure de support, des sondes de niveau et un câblage étanche.',
        ],
        'options' => ['Cuve de stockage, irrigation goutte-à-goutte, éclairage avec batterie auxiliaire ou contrôle à distance.'],
    ],
];
