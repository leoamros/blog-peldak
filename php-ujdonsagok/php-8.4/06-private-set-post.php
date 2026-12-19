<?php

final class Post
{
    public function __construct(
        public private(set) string $slug,
        public private(set) DateTimeImmutable $date,
        public private(set) ?DateTimeImmutable $modified = null,
    ) {}

    public DateTimeImmutable $lastModified {
        get => $this->modified ?? $this->date;
    }
}

$post = new Post('php-8-4', new DateTimeImmutable('2026-11-06'));
echo $post->lastModified->format('Y-m-d'), PHP_EOL;

$updated = new Post('php-8-4', new DateTimeImmutable('2026-11-06'), new DateTimeImmutable('2026-12-19'));
echo $updated->lastModified->format('Y-m-d'), PHP_EOL;

try {
    $post->slug = 'mas';
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
