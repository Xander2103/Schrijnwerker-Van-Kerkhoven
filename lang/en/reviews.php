<?php

/*
|--------------------------------------------------------------------------
| Reviews section — English
|--------------------------------------------------------------------------
|
| Every label in the reviews section, plus the English translation of each
| review that was NOT written in English. English-language reviews would sit
| as originals in config/reviews.php and do not belong here.
|
*/

return [
    'eyebrow'        => 'Client reviews',
    'heading'        => 'What our clients say',
    'intro'          => 'Honest work, satisfied clients — read what others say about our joinery.',
    'write'          => 'Write a review on Google',
    'prev'           => 'Previous review',
    'next'           => 'Next review',
    'dots'           => 'Reviews',
    'aria'           => 'Client reviews',
    'slide_label'    => 'Review :number — :name',
    'stars_label'    => ':rating out of 5 stars',
    'google_reviews' => 'Google Reviews',
    'count'          => ':count review|:count reviews',
    'decimal_point'  => '.',

    // Relative date as Google shows it ('age' in config/reviews.php).
    'age' => [
        'day'   => '{1} a day ago|[2,*] :count days ago',
        'week'  => '{1} a week ago|[2,*] :count weeks ago',
        'month' => '{1} a month ago|[2,*] :count months ago',
        'year'  => '{1} a year ago|[2,*] :count years ago',
    ],

    // Translations, keyed as in config/reviews.php. Content and meaning stay
    // identical to the original; paragraphs stay paragraphs.
    'texts' => [
        // Original: French.
        'jose-abad-villanueva' => [
            'As an architect, this is the second time I have used their services. The work borders on perfection, with attention to detail. And that for a price not so different from that of "turnkey" companies... The other reviews confirm what I say.',
            'And for novices: let them give you advice and then install. You will see the result. Thanks again, Steve and Tineke 🙂',
        ],
        // Original: Dutch.
        'wietse-nauwelaerts' => 'Steve and his team are old-school in the good sense of the word. They know their craft and deliver top quality. Recommended.',
        'annick-hendrickx'   => 'Great work delivered, super quality, price certainly very good considering the quality materials. Very good communication.',
        'helena-demuynck'    => 'For our 1930s house, we once again had wooden windows and a back door made in that authentic style. Pleasant collaboration, good communication.',
        'myr-ver'            => 'You really notice the difference when people know their trade and love it. Thank you!',
        'frederic-bossaert'  => 'Super customer-friendly, good communication, excellent materials at a fair price.',
        'jos-si'             => 'They did very good work.',
        // Original: French.
        'marie-claude-borre' => 'This is a company on a human scale, attentive to aesthetics and detail, passionate about its craft and charging honest prices.',
    ],
];
