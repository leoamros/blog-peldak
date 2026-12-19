<?php

namespace App\Blog;

use Carbon\CarbonImmutable;

/**
 * Egy blogcikk a Markdown-fájlból.
 */
final readonly class Post
{
    public function __construct(
        public string $slug,
        public string $title,
        public string $description,
        public CarbonImmutable $date,
        public string $markdown,
    ) {}

    /**
     * Megjelent-e már (a dátuma nem a jövőben van).
     */
    public function isPublished(): bool
    {
        return $this->date->lessThanOrEqualTo(CarbonImmutable::today());
    }
}
