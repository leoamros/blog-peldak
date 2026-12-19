<?php

#[\NoDiscard('különben elveszik a módosított dátum')]
function withPublishDate(array $post, string $date): array
{
    $post['date'] = $date;

    return $post;
}

$post = ['slug' => 'php-8-5'];

withPublishDate($post, '2026-11-24');          // figyelmeztetés
$post = withPublishDate($post, '2026-11-24');  // rendben
(void) withPublishDate($post, '2026-12-01');   // szándékosan eldobva, nincs figyelmeztetés

$date = new DateTimeImmutable('2026-11-24');
$date->setTime(10, 0);
