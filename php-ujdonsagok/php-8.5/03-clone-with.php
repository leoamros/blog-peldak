<?php

final readonly class Post
{
    public function __construct(
        public string $slug,
        public string $title,
        public ?string $outdated = null,
    ) {}

    public function markOutdated(string $note): self
    {
        return clone($this, ['outdated' => $note]);
    }
}

$post = new Post('mysqli-mysql-es-php-5-5', 'MySQLi, MySQL és PHP 5.5');
$old = $post->markOutdated('A mysql_* függvények PHP 7 óta nincsenek.');

var_dump($post->outdated, $old->outdated, $old->slug);

// Kívülről nem megy:
try {
    clone($post, ['title' => 'Felülírva kívülről']);
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
