<?php

return [
    'enabled' => true,

    'google_rating' => 4.9,
    'google_count'  => 9,

    'handelsgids_rating' => 4.2,
    'handelsgids_count'  => 1,

    // Add your Google review link here to show the
    // "Schrijf een review op Google" button below the reviews carousel
    // (button label: 'write' in lang/{nl,fr,en}/reviews.php).
    // Find it via: Google Maps → your business → "Get more reviews" → copy the link.
    // Leave null to hide the button completely.
    'review_write_url'   => 'https://www.google.com/search?sca_esv=c6c16ab1eb0a4421&sxsrf=ANbL-n5KcrFHiUw7Z8Yj9Ac48RlmFxqQkA:1781546024589&si=AL3DRZEsmMGCryMMFSHJ3StBhOdZ2-6yYkXd_doETEE1OR-qOQMiSdllpPRXTBQNZgxx9WhV-qnvtzBPndfKXHazp9pddayqz8TWddGzkxlX-_OpI7sutTQ3jd5boDBjzRft5sk2baKcVuNNPh3hmJ_vhZLE9YaezqwQlz5cWKuSFeX-PLunut0%3D&q=Algemene+Schrijnwerkerij+bvba+Van+Kerkhoven+Reviews&sa=X&ved=2ahUKEwiQ-MiP6ImVAxVqhv0HHZ49M5UQ0bkNegQIKBAF&cshid=1781546032294276&biw=1706&bih=1140&dpr=0.75',

    /*
     * Reviews are manually configured. They are not automatically synced
     * from Google or any external platform. Newest first; each reviewer
     * only once (guarded by tests/Feature/ReviewsSectionTest.php).
     *
     * This file is the SOURCE: every review keeps its original text, word for
     * word as posted on Google, in the language it was written in. Never
     * correct spelling, grammar, punctuation or emoji in an original. The
     * original is shown as-is on the site in its own language; translations
     * live in lang/{nl,fr,en}/reviews.php under 'texts.<key>' and are only
     * used for the other languages (App\Support\Reviews).
     *
     * Per item (keyed by a stable slug, also used as the translation key):
     * - 'name'     reviewer name exactly as on Google (never translated)
     * - 'rating'   1–5 stars
     * - 'source'   badge text, e.g. 'Google' (never translated)
     * - 'language' language of the original review: 'nl', 'fr' or 'en'
     * - 'original' original text: a string, or a list of strings for multiple
     *              paragraphs (null = rating only, not shown in the carousel)
     * - 'age'      how long ago Google said it was posted, as
     *              ['value' => 6, 'unit' => 'month'] (units: day, week,
     *              month, year) — rendered per language via 'age' in
     *              lang/{locale}/reviews.php; null = no date shown
     * - 'service'  optional service tag from Google (informational only,
     *              not displayed)
     *
     * A new review needs its original here plus a translation under
     * 'texts.<key>' in every OTHER language file; the test suite fails until
     * all three languages are complete.
     */
    'items' => [
        'jose-abad-villanueva' => [
            'name'     => 'José ABAD VILLANUEVA',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'fr',
            'age'      => null,
            'original' => [
                'Étant architecte, c\'est la deuxième fois que je fais appel à leurs services. Le travail frôle la perfection et le soucis du détail. Et ce pour un prix pas si différent les sociétés "clé sur porte"... Les autres avis confirme mes dires.',
                'Et pour les novices, laissez les vous donner des conseils et ensuite placer. Vous verrez le résultat. Merci encore Steve et Tineke 🙂',
            ],
        ],
        'wietse-nauwelaerts' => [
            'name'     => 'Wietse Nauwelaerts',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => null,
            'service'  => 'Houtfreeswerk op maat',
            'original' => 'Steve en zijn team zijn old-skool in de goeie zin van het woord. Ze kennen hun stiel en leveren top kwaliteit. Een aanrader.',
        ],
        'annick-hendrickx' => [
            'name'     => 'Annick Hendrickx',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => ['value' => 1, 'unit' => 'year'],
            'original' => 'Prima werk geleverd, super kwaliteit, prijs zeker heel goed in functie van het kwalitatief materiaal. Hele goede communicatie.',
        ],
        'helena-demuynck' => [
            'name'     => 'Helena Demuynck',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => ['value' => 1, 'unit' => 'year'],
            'original' => 'Wij hebben voor ons jaren 30 huis opnieuw houten ramen en een achterdeur laten maken in die authentieke stijl. Fijne samenwerking gehad, goede communicatie.',
        ],
        'myr-ver' => [
            'name'     => 'myr ver',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => ['value' => 6, 'unit' => 'month'],
            'original' => 'Je merkt echt het verschil als mensen hun vak kennen en er van houden. Dank u!',
        ],
        'frederic-bossaert' => [
            'name'     => 'Frederic Bossaert',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => ['value' => 7, 'unit' => 'year'],
            'original' => 'Super klant vriendelijk, goede communicatie, uitstekende materialen tegen een correcte prijs.',
        ],
        'jos-si' => [
            'name'     => 'Jos Si',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'nl',
            'age'      => ['value' => 7, 'unit' => 'year'],
            'original' => 'Hebben heel goed werk geleverd.',
        ],
        'marie-claude-borre' => [
            'name'     => 'Marie-Claude Borre',
            'rating'   => 5,
            'source'   => 'Google',
            'language' => 'fr',
            'age'      => ['value' => 2, 'unit' => 'year'],
            'original' => 'Voici une entreprise à taille humaine, soucieuse de l\'esthétique, du détail, passionnée par son métier et qui pratique des prix honnêtes.',
        ],
        'maciej-majlowski' => [
            'name'     => 'maciej majlowski',
            'rating'   => 4,
            'source'   => 'Google',
            'language' => null,
            'age'      => ['value' => 6, 'unit' => 'year'],
            'original' => null,
        ],
    ],
];
