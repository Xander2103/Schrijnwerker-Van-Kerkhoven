<?php

/*
|--------------------------------------------------------------------------
| Reviewsectie — Nederlands
|--------------------------------------------------------------------------
|
| Alle labels van de reviewsectie, plus de Nederlandse vertaling van elke
| review die NIET in het Nederlands geschreven is. Nederlandstalige reviews
| staan als origineel in config/reviews.php en horen hier niet thuis.
|
*/

return [
    'eyebrow'        => 'Klantervaringen',
    'heading'        => 'Wat onze klanten zeggen',
    'intro'          => 'Eerlijk werk, tevreden klanten — bekijk wat anderen over ons schrijnwerk vertellen.',
    'write'          => 'Schrijf een review op Google',
    'prev'           => 'Vorige review',
    'next'           => 'Volgende review',
    'dots'           => 'Reviews',
    'aria'           => 'Klantenrecensies',
    'slide_label'    => 'Review :number — :name',
    'stars_label'    => ':rating van 5 sterren',
    'google_reviews' => 'Google Reviews',
    'count'          => ':count review|:count reviews',
    'decimal_point'  => ',',

    // Relatieve datum zoals Google die toont ('age' in config/reviews.php).
    'age' => [
        'day'   => '{1} een dag geleden|[2,*] :count dagen geleden',
        'week'  => '{1} een week geleden|[2,*] :count weken geleden',
        'month' => '{1} een maand geleden|[2,*] :count maanden geleden',
        'year'  => '{1} een jaar geleden|[2,*] :count jaar geleden',
    ],

    // Vertalingen, per sleutel uit config/reviews.php. Inhoud en betekenis
    // blijven gelijk aan het origineel; alinea's blijven alinea's.
    'texts' => [
        // Origineel: Frans.
        'jose-abad-villanueva' => [
            'Als architect doe ik nu voor de tweede keer een beroep op hun diensten. Het werk is bijna perfect, met oog voor detail. En dat voor een prijs die niet zo veel verschilt van die van "sleutel-op-de-deur"-bedrijven... De andere reviews bevestigen wat ik zeg.',
            'En voor de leken: laat hen u advies geven en daarna plaatsen. U zult het resultaat zien. Nogmaals bedankt, Steve en Tineke 🙂',
        ],
        // Origineel: Frans.
        'marie-claude-borre' => 'Dit is een bedrijf op mensenmaat, met zorg voor esthetiek en detail, gepassioneerd door zijn vak en met eerlijke prijzen.',
    ],
];
