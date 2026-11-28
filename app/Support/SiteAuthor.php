<?php

namespace App\Support;

/**
 * The person behind the site (config/garcia.php, "author"). One source for the
 * article byline and the schema.org Person used across the JSON-LD.
 */
class SiteAuthor
{
    public static function name(): string
    {
        return config('garcia.author.name', 'David Garcia');
    }

    public static function schemaId(): string
    {
        return url('/').'#david-garcia';
    }

    /** Full Person entity. */
    public static function schema(): array
    {
        return array_filter([
            '@type' => 'Person',
            '@id' => self::schemaId(),
            'name' => self::name(),
            'url' => url('/'),
            'jobTitle' => config('garcia.author.job_title'),
            'sameAs' => config('garcia.author.same_as', []),
        ]);
    }

    /** Short reference to the same Person, for use next to the full entity. */
    public static function schemaReference(): array
    {
        return ['@type' => 'Person', '@id' => self::schemaId(), 'name' => self::name()];
    }
}
