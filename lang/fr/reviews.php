<?php

/*
|--------------------------------------------------------------------------
| Section avis — français
|--------------------------------------------------------------------------
|
| Tous les libellés de la section avis, plus la traduction française de chaque
| avis qui n'a PAS été rédigé en français. Les avis en français figurent en
| version originale dans config/reviews.php et n'ont pas leur place ici.
|
*/

return [
    'eyebrow'        => 'Avis clients',
    'heading'        => 'Ce que disent nos clients',
    'intro'          => 'Un travail honnête, des clients satisfaits — découvrez ce que d\'autres disent de notre menuiserie.',
    'write'          => 'Rédiger un avis sur Google',
    'prev'           => 'Avis précédent',
    'next'           => 'Avis suivant',
    'dots'           => 'Avis',
    'aria'           => 'Avis des clients',
    'slide_label'    => 'Avis :number — :name',
    'stars_label'    => ':rating sur 5 étoiles',
    'google_reviews' => 'Avis Google',
    'count'          => ':count avis',
    'decimal_point'  => ',',

    // Date relative telle que Google l'affiche ('age' dans config/reviews.php).
    'age' => [
        'day'   => '{1} il y a un jour|[2,*] il y a :count jours',
        'week'  => '{1} il y a une semaine|[2,*] il y a :count semaines',
        'month' => '{1} il y a un mois|[2,*] il y a :count mois',
        'year'  => '{1} il y a un an|[2,*] il y a :count ans',
    ],

    // Traductions, par clé de config/reviews.php. Contenu et sens identiques
    // à l'original ; les paragraphes restent des paragraphes.
    'texts' => [
        // Original : néerlandais.
        'wietse-nauwelaerts' => 'Steve et son équipe sont old school, dans le bon sens du terme. Ils connaissent leur métier et livrent une qualité au top. À recommander.',
        'annick-hendrickx'   => 'Du très bon travail, une super qualité, un prix certainement très bon compte tenu des matériaux de qualité. Très bonne communication.',
        'helena-demuynck'    => 'Pour notre maison des années 30, nous avons de nouveau fait réaliser des fenêtres en bois et une porte arrière dans ce style authentique. Collaboration agréable, bonne communication.',
        'myr-ver'            => 'On remarque vraiment la différence quand les gens connaissent leur métier et l\'aiment. Merci !',
        'frederic-bossaert'  => 'Super aimables avec les clients, bonne communication, d\'excellents matériaux à un prix correct.',
        'jos-si'             => 'Ils ont fait du très bon travail.',
    ],
];
