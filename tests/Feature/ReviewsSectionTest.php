<?php

namespace Tests\Feature;

use App\Support\Reviews;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReviewsSectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.sections.reviews' => true, 'reviews.enabled' => true]);
    }

    public static function localeProvider(): array
    {
        return ['nl' => ['nl'], 'fr' => ['fr'], 'en' => ['en']];
    }

    private static function normalize(string $value): string
    {
        return Str::of(Str::ascii($value))->lower()->squish()->toString();
    }

    private static function plainText(array $review): string
    {
        return implode(' ', (array) ($review['original'] ?? []));
    }

    /** @return array<string, array<string, mixed>> */
    private static function reviewsWithText(): array
    {
        return array_filter(config('reviews.items'), fn ($r) => !empty($r['original']));
    }

    private function reviewsHtml(string $locale): string
    {
        $html = $this->get("/{$locale}")->assertOk()->getContent();
        $anchor = strpos($html, 'id="reviews"');
        $this->assertNotFalse($anchor, 'Reviews section missing');
        $start = strrpos(substr($html, 0, $anchor), '<section');

        return substr($html, $start, strpos($html, '</section>', $anchor) - $start);
    }

    /** Visible text of the section, HTML entities decoded, whitespace squished. */
    private function reviewsText(string $locale): string
    {
        return Str::squish(html_entity_decode(strip_tags($this->reviewsHtml($locale)), ENT_QUOTES | ENT_HTML5));
    }

    // ── Data integrity ───────────────────────────────────────────────────

    public function test_no_reviewer_is_listed_twice(): void
    {
        $names = array_map(fn ($r) => self::normalize($r['name']), config('reviews.items'));

        $this->assertSame(
            [],
            array_keys(array_filter(array_count_values($names), fn ($n) => $n > 1)),
            'Duplicate reviewer in config/reviews.php'
        );
    }

    public function test_no_review_text_is_listed_twice(): void
    {
        $texts = array_filter(array_map(
            fn ($r) => self::normalize(self::plainText($r)),
            config('reviews.items')
        ));

        $this->assertSame(
            [],
            array_keys(array_filter(array_count_values($texts), fn ($n) => $n > 1)),
            'Duplicate review text in config/reviews.php'
        );
    }

    public function test_google_count_covers_all_listed_google_reviews(): void
    {
        $google = array_filter(config('reviews.items'), fn ($r) => ($r['source'] ?? null) === 'Google');

        $this->assertGreaterThanOrEqual(count($google), config('reviews.google_count'));
    }

    public function test_newest_reviews_are_listed_first(): void
    {
        $names = array_column(array_values(config('reviews.items')), 'name');

        $this->assertSame('José ABAD VILLANUEVA', $names[0]);
        $this->assertSame('Wietse Nauwelaerts', $names[1]);
    }

    public function test_all_nine_google_reviews_are_kept_in_order(): void
    {
        $this->assertSame([
            'José ABAD VILLANUEVA',
            'Wietse Nauwelaerts',
            'Annick Hendrickx',
            'Helena Demuynck',
            'myr ver',
            'Frederic Bossaert',
            'Jos Si',
            'Marie-Claude Borre',
            'maciej majlowski',
        ], array_column(array_values(config('reviews.items')), 'name'));
    }

    public function test_every_original_declares_a_supported_language(): void
    {
        foreach (self::reviewsWithText() as $key => $review) {
            $this->assertContains($review['language'] ?? null, Reviews::LOCALES, "Review {$key} has no valid 'language'.");
        }
    }

    public function test_every_review_is_translated_into_every_other_language(): void
    {
        foreach (self::reviewsWithText() as $key => $review) {
            $paragraphs = count((array) $review['original']);

            foreach (Reviews::LOCALES as $locale) {
                $translationKey = "reviews.texts.{$key}";

                if ($locale === $review['language']) {
                    $this->assertFalse(
                        Lang::has($translationKey, $locale, false),
                        "lang/{$locale}/reviews.php must not override the {$locale} original of {$key}."
                    );
                    continue;
                }

                $this->assertTrue(
                    Lang::has($translationKey, $locale, false),
                    "Missing translation texts.{$key} in lang/{$locale}/reviews.php"
                );
                $translation = (array) Lang::get($translationKey, [], $locale, false);
                $this->assertCount($paragraphs, $translation, "texts.{$key} in lang/{$locale}/reviews.php must keep {$paragraphs} paragraph(s).");
                $this->assertNotContains('', array_map('trim', $translation));
            }
        }
    }

    public function test_translations_only_exist_for_configured_reviews(): void
    {
        $keys = array_keys(self::reviewsWithText());

        foreach (Reviews::LOCALES as $locale) {
            $extra = array_diff(array_keys((array) Lang::get('reviews.texts', [], $locale, false)), $keys);
            $this->assertSame([], array_values($extra), "Orphan translations in lang/{$locale}/reviews.php");
        }
    }

    public function test_every_label_exists_in_every_language(): void
    {
        $labels = array_keys(Lang::get('reviews', [], 'nl', false));

        foreach (Reviews::LOCALES as $locale) {
            $this->assertEqualsCanonicalizing($labels, array_keys(Lang::get('reviews', [], $locale, false)), "Label set differs in lang/{$locale}/reviews.php");

            foreach (config('reviews.items') as $key => $review) {
                if (!empty($review['age'])) {
                    $this->assertTrue(
                        Lang::has("reviews.age.{$review['age']['unit']}", $locale, false),
                        "Review {$key}: no age label for unit '{$review['age']['unit']}' in {$locale}"
                    );
                }
            }
        }
    }

    // ── Rendering ────────────────────────────────────────────────────────

    #[DataProvider('localeProvider')]
    public function test_all_reviews_with_text_are_rendered_in_config_order(string $locale): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertSame(count(self::reviewsWithText()), substr_count($html, '<article'));

        $this->get("/{$locale}")->assertSeeInOrder(array_column(array_values(self::reviewsWithText()), 'name'));
    }

    #[DataProvider('localeProvider')]
    public function test_jose_review_is_the_active_first_slide(string $locale): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertMatchesRegularExpression(
            '/<article\s+class="review-card is-active"[^>]*aria-label="José ABAD VILLANUEVA"/',
            $html
        );
    }

    #[DataProvider('localeProvider')]
    public function test_no_translated_from_note_is_shown(string $locale): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertStringNotContainsString('review-translated', $html);
        foreach (['Vertaald uit', 'Traduit du', 'Translated from', 'Vertaald door', 'Traduit par', 'Translated by'] as $note) {
            $this->assertStringNotContainsStringIgnoringCase($note, $html);
        }
    }

    public static function localizedTextProvider(): array
    {
        return [
            'nl' => ['nl', [
                'Als architect doe ik nu voor de tweede keer een beroep op hun diensten.',
                '"sleutel-op-de-deur"-bedrijven',
                'Steve en zijn team zijn old-skool in de goeie zin van het woord.',
                'Dit is een bedrijf op mensenmaat',
            ], [
                'Voici une entreprise à taille humaine',
                'Étant architecte',
                'As an architect',
                'turnkey',
            ]],
            'fr' => ['fr', [
                'Étant architecte, c\'est la deuxième fois que je fais appel à leurs services.',
                'Steve et son équipe sont old school, dans le bon sens du terme.',
                'Voici une entreprise à taille humaine',
                'Ils ont fait du très bon travail.',
            ], [
                'Steve en zijn team',
                'Hebben heel goed werk geleverd.',
                'Als architect',
                'As an architect',
            ]],
            'en' => ['en', [
                'As an architect, this is the second time I have used their services.',
                'Steve and his team are old-school in the good sense of the word.',
                'This is a company on a human scale',
                'They did very good work.',
            ], [
                'Steve en zijn team',
                'Voici une entreprise',
                'Als architect',
                'Étant architecte',
            ]],
        ];
    }

    #[DataProvider('localizedTextProvider')]
    public function test_reviews_are_shown_in_the_active_language(string $locale, array $expected, array $foreign): void
    {
        $text = $this->reviewsText($locale);

        foreach ($expected as $snippet) {
            $this->assertStringContainsString($snippet, $text);
        }
        foreach ($foreign as $snippet) {
            $this->assertStringNotContainsString($snippet, $text);
        }
    }

    #[DataProvider('localeProvider')]
    public function test_every_review_text_matches_the_active_language(string $locale): void
    {
        $text = $this->reviewsText($locale);

        foreach (self::reviewsWithText() as $key => $review) {
            foreach (Reviews::paragraphs($key, $review, $locale) as $paragraph) {
                $this->assertStringContainsString(Str::squish($paragraph), $text, "Review {$key} not shown in {$locale}");
            }
        }
    }

    #[DataProvider('localeProvider')]
    public function test_multi_paragraph_review_renders_separate_paragraphs(string $locale): void
    {
        $html = $this->reviewsHtml($locale);
        $paragraphs = Reviews::paragraphs('jose-abad-villanueva', config('reviews.items.jose-abad-villanueva'), $locale);

        $this->assertCount(2, $paragraphs);
        $this->assertMatchesRegularExpression(
            '#<p>' . preg_quote(e($paragraphs[0]), '#') . '</p>\s*<p>' . preg_quote(e($paragraphs[1]), '#') . '</p>#u',
            $html
        );
    }

    public function test_jose_original_is_stored_word_for_word(): void
    {
        // Exactly as posted on Google, uncorrected ("le soucis", "confirme",
        // "laissez les", the missing "de") — never "fix" an original.
        $this->assertSame([
            'Étant architecte, c\'est la deuxième fois que je fais appel à leurs services. Le travail frôle la perfection et le soucis du détail. Et ce pour un prix pas si différent les sociétés "clé sur porte"... Les autres avis confirme mes dires.',
            'Et pour les novices, laissez les vous donner des conseils et ensuite placer. Vous verrez le résultat. Merci encore Steve et Tineke 🙂',
        ], config('reviews.items.jose-abad-villanueva.original'));
        $this->assertSame('fr', config('reviews.items.jose-abad-villanueva.language'));
    }

    public function test_every_original_is_rendered_byte_for_byte_in_its_own_language(): void
    {
        foreach (self::reviewsWithText() as $key => $review) {
            $html = $this->reviewsHtml($review['language']);
            preg_match('#aria-label="' . preg_quote(e($review['name']), '#') . '"[^>]*>(.*?)</article>#su', $html, $m);
            $this->assertNotEmpty($m, "Card for {$key} missing on /{$review['language']}");
            preg_match_all('#<p>(.*?)</p>#su', $m[1], $p);

            $this->assertSame(
                (array) $review['original'],
                array_map(fn ($s) => html_entity_decode($s, ENT_QUOTES | ENT_HTML5), $p[1]),
                "Original of {$key} is not shown verbatim on /{$review['language']}"
            );
        }
    }

    public function test_translations_keep_the_original_emoji(): void
    {
        foreach (self::reviewsWithText() as $key => $review) {
            preg_match_all('/\p{Extended_Pictographic}/u', implode(' ', (array) $review['original']), $m);

            foreach (Reviews::LOCALES as $locale) {
                preg_match_all('/\p{Extended_Pictographic}/u', implode(' ', Reviews::paragraphs($key, $review, $locale)), $t);
                $this->assertSame($m[0], $t[0], "Emoji of {$key} differ in {$locale}");
            }
        }
    }

    public function test_dutch_originals_are_shown_verbatim_on_the_dutch_site(): void
    {
        $this->get('/nl')
            ->assertSee('Wietse Nauwelaerts')
            ->assertSee('Steve en zijn team zijn old-skool in de goeie zin van het woord.')
            ->assertSee('Super klant vriendelijk, goede communicatie, uitstekende materialen tegen een correcte prijs.');
    }

    public static function labelProvider(): array
    {
        return [
            'nl' => ['nl', ['Wat onze klanten zeggen', 'Google Reviews', '9 reviews', '4,9', 'een jaar geleden', '6 maanden geleden', '7 jaar geleden', '2 jaar geleden', 'Schrijf een review op Google']],
            'fr' => ['fr', ['Ce que disent nos clients', 'Avis Google', '9 avis', '4,9', 'il y a un an', 'il y a 6 mois', 'il y a 7 ans', 'il y a 2 ans', 'Rédiger un avis sur Google']],
            'en' => ['en', ['What our clients say', 'Google Reviews', '9 reviews', '4.9', 'a year ago', '6 months ago', '7 years ago', '2 years ago', 'Write a review on Google']],
        ];
    }

    #[DataProvider('labelProvider')]
    public function test_labels_dates_and_count_are_translated(string $locale, array $labels): void
    {
        $text = $this->reviewsText($locale);

        foreach ($labels as $label) {
            $this->assertStringContainsString($label, $text);
        }
    }

    public static function foreignLabelProvider(): array
    {
        return [
            'nl' => ['nl', ['il y a', ' ago', 'Avis', 'Previous', 'précédent']],
            'fr' => ['fr', ['geleden', ' ago', 'Reviews', 'reviews', 'Review ', 'Vorige', 'Previous']],
            'en' => ['en', ['geleden', 'il y a', 'Avis', 'Vorige', 'précédent']],
        ];
    }

    #[DataProvider('foreignLabelProvider')]
    public function test_no_labels_from_another_language_leak_in(string $locale, array $foreign): void
    {
        $html = $this->reviewsHtml($locale);
        preg_match_all('/aria-label="([^"]*)"/', $html, $m);
        $visibleAndAria = $this->reviewsText($locale) . ' ' . html_entity_decode(implode(' ', $m[1]), ENT_QUOTES | ENT_HTML5);

        foreach ($foreign as $snippet) {
            $this->assertStringNotContainsString($snippet, $visibleAndAria);
        }
    }

    #[DataProvider('localeProvider')]
    public function test_names_stars_and_google_badges_are_unchanged(string $locale): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertSame(count(self::reviewsWithText()), substr_count($html, '<span class="review-source-badge">Google</span>'));
        foreach (self::reviewsWithText() as $review) {
            $stars = str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']);
            $this->assertStringContainsString('aria-label="' . e($review['name']) . '"', $html);
            $this->assertStringContainsString($stars, Str::of(strip_tags($html))->replaceMatches('/\s+/', '')->toString());
        }
    }

    public function test_missing_translation_falls_back_to_the_original(): void
    {
        $review = ['language' => 'nl', 'original' => 'Origineel.'];

        $this->assertSame(['Origineel.'], Reviews::paragraphs('bestaat-niet', $review, 'fr'));
        $this->assertSame([], Reviews::paragraphs('bestaat-niet', ['language' => null, 'original' => null], 'fr'));
    }

    // ── SEO ──────────────────────────────────────────────────────────────

    #[DataProvider('localeProvider')]
    public function test_structured_data_contains_no_reviews_or_ratings(string $locale): void
    {
        $html = $this->get("/{$locale}")->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $json = implode('', $m[1]);

        $this->assertNotSame('', $json);
        foreach (['aggregateRating', 'ratingValue', '"review"', '"Review"', 'reviewBody'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $json);
        }
        foreach (config('reviews.items') as $review) {
            $this->assertStringNotContainsString($review['name'], $json);
        }
    }
}
