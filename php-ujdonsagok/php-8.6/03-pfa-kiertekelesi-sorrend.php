<?php

function publishDate(): string
{
    echo "publishDate() lefutott\n";

    return '2026-11-28';
}

function publish(string $slug, string $date): void
{
    echo "$slug: $date\n";
}

$arrow = fn (string $slug) => publish($slug, publishDate());
$partial = publish(?, publishDate());

echo "--- hívás előtt ---\n";
$arrow('php-8-6');
$partial('php-8-6');
