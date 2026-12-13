<?php

namespace App\Support;

use Illuminate\Support\Facades\Lang;

/**
 * Read-only helper around config/reviews.php and lang/{locale}/reviews.php.
 *
 * The config holds each review once, in its original language (the source).
 * This class picks the text a visitor sees: the original when the site
 * language matches, otherwise the translation from lang/{locale}/reviews.php.
 */
class Reviews
{
    public const LOCALES = ['nl', 'fr', 'en'];

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return (array) config('reviews.items', []);
    }

    /**
     * Reviews with text, in config order, ready to render for one locale.
     *
     * @return array<int, array{key: string, name: string, rating: int, source: ?string, paragraphs: array<int, string>, age: ?string}>
     */
    public static function forLocale(string $locale): array
    {
        $out = [];

        foreach (self::all() as $key => $review) {
            $paragraphs = self::paragraphs((string) $key, $review, $locale);

            if ($paragraphs === []) {
                continue; // rating only — nothing to show in the carousel
            }

            $out[] = [
                'key'        => (string) $key,
                'name'       => $review['name'],
                'rating'     => (int) $review['rating'],
                'source'     => $review['source'] ?? null,
                'paragraphs' => $paragraphs,
                'age'        => self::ageLabel($review['age'] ?? null, $locale),
            ];
        }

        return $out;
    }

    /**
     * The text of one review in the given locale, as a list of paragraphs.
     * Falls back to the original when a translation is missing (the test
     * suite makes sure that never ships).
     *
     * @return array<int, string>
     */
    public static function paragraphs(string $key, array $review, string $locale): array
    {
        $original = array_values(array_filter((array) ($review['original'] ?? []), 'strlen'));

        if ($original === [] || ($review['language'] ?? null) === $locale) {
            return $original;
        }

        $translationKey = "reviews.texts.{$key}";

        if (!Lang::has($translationKey, $locale, false)) {
            return $original;
        }

        return array_values((array) Lang::get($translationKey, [], $locale, false));
    }

    /**
     * "6 maanden geleden" / "il y a 6 mois" / "6 months ago".
     *
     * @param  array{value: int, unit: string}|null  $age
     */
    public static function ageLabel(?array $age, string $locale): ?string
    {
        if (empty($age['value']) || empty($age['unit'])) {
            return null;
        }

        return trans_choice("reviews.age.{$age['unit']}", (int) $age['value'], [], $locale);
    }

    /** A rating such as 4.9 with the locale's decimal separator (4,9 in NL/FR). */
    public static function formatRating(float $rating, string $locale): string
    {
        return number_format($rating, 1, Lang::get('reviews.decimal_point', [], $locale), '');
    }
}
