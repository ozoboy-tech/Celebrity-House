<?php

declare(strict_types=1);

return [
    'note' => 'Identités, postes et coordonnées fictifs en attendant les profils validés.',
    // Déposer les portraits approuvés dans assets/images/equipe/, idéalement en WebP carré de 800 × 800 px.
    // Le champ photo contient le nom du fichier. La silhouette s’affiche tant que ce fichier manque.
    'members' => [
        ['name' => 'Prénom Nom', 'position' => 'Directrice générale', 'role' => 'Fixe les priorités de l’agence et arbitre les décisions sur les projets.', 'photo' => 'direction-generale.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
        ['name' => 'Prénom Nom', 'position' => 'Chef d’équipe terrain', 'role' => 'Prépare les consignes et suit le déroulement des opérations sur place.', 'photo' => 'equipe-terrain.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
        ['name' => 'Prénom Nom', 'position' => 'Responsable informatique et digital', 'role' => 'Suit les outils numériques et prépare les supports digitaux des opérations.', 'photo' => 'informatique-digital.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
        ['name' => 'Prénom Nom', 'position' => 'Responsable commerciale', 'role' => 'Recueille les besoins des marques et prépare les propositions de prestation.', 'photo' => 'responsable-commerciale.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
        ['name' => 'Prénom Nom', 'position' => 'Coordinatrice événementielle', 'role' => 'Prépare le déroulé des événements et coordonne les interventions prévues.', 'photo' => 'coordination-evenementielle.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
        ['name' => 'Prénom Nom', 'position' => 'Responsable des animatrices', 'role' => 'Répartit les postes d’accueil et de présentation et transmet les consignes à l’équipe.', 'photo' => 'responsable-animatrices.webp', 'email' => 'prenom@exemple.invalid', 'phone' => '+223 00 00 00 00'],
    ],
];
