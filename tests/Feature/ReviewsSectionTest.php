<?php

namespace Tests\Feature;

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
        return implode(' ', (array) ($review['text'] ?? []));
    }

    private function reviewsHtml(string $locale): string
    {
        $html = $this->get("/{$locale}")->assertOk()->getContent();
        $start = strpos($html, 'id="reviews"');
        $this->assertNotFalse($start, 'Reviews section missing');

        return substr($html, $start, strpos($html, '</section>', $start) - $start);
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

    public function test_every_translated_review_has_a_label_in_every_locale(): void
    {
        foreach (config('reviews.items') as $review) {
            if (empty($review['translated_from'])) {
                continue;
            }
            foreach (['nl', 'fr', 'en'] as $locale) {
                $this->assertTrue(
                    Lang::has('site.reviews_translated_from.' . $review['translated_from'], $locale, false),
                    "Missing reviews_translated_from.{$review['translated_from']} in lang/{$locale}/site.php"
                );
            }
        }
    }

    public function test_newest_reviews_are_listed_first(): void
    {
        $names = array_column(config('reviews.items'), 'name');

        $this->assertSame('José ABAD VILLANUEVA', $names[0]);
        $this->assertSame('Wietse Nauwelaerts', $names[1]);
    }

    // ── Rendering ────────────────────────────────────────────────────────

    #[DataProvider('localeProvider')]
    public function test_all_reviews_with_text_are_rendered_in_config_order(string $locale): void
    {
        $withText = array_filter(config('reviews.items'), fn ($r) => !empty($r['text']));
        $html = $this->reviewsHtml($locale);

        $this->assertSame(count($withText), substr_count($html, '<article'));

        $this->get("/{$locale}")->assertSeeInOrder(array_column($withText, 'name'));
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
    public function test_multi_paragraph_review_renders_separate_paragraphs(string $locale): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertMatchesRegularExpression(
            '#<p>Als architect heb ik .*?&quot;turnkey&quot;-bedrijven.*?</p>\s*<p>En voor degenen .*?Steve en Tineke\. 😊</p>#su',
            $html
        );
    }

    #[DataProvider('localeProvider')]
    public function test_wietse_review_is_rendered(string $locale): void
    {
        $this->get("/{$locale}")
            ->assertSee('Wietse Nauwelaerts')
            ->assertSee('Steve en zijn team zijn old-skool in de goeie zin van het woord.');
    }

    public static function translationNoteProvider(): array
    {
        return [
            'nl' => ['nl', 'Vertaald uit het Frans'],
            'fr' => ['fr', 'Traduit du français'],
            'en' => ['en', 'Translated from French'],
        ];
    }

    #[DataProvider('translationNoteProvider')]
    public function test_translation_note_is_shown_only_on_the_translated_review(string $locale, string $label): void
    {
        $html = $this->reviewsHtml($locale);

        $this->assertSame(1, substr_count($html, 'class="review-translated"'));
        $this->assertMatchesRegularExpression(
            '#aria-label="José ABAD VILLANUEVA"(?:(?!</article>).)*<span class="review-translated">' . preg_quote($label, '#') . '</span>#su',
            $html
        );
    }
}
