<?php

$posts = [
    ['slug' => 'harc-a-cache-sel-1-resz', 'year' => 2015, 'categories' => ['php']],
    ['slug' => 'a-this-valtozo', 'year' => 2019, 'categories' => ['php']],
    ['slug' => 'laravel-13-cache', 'year' => 2026, 'categories' => ['php']],
];

var_dump(array_find($posts, fn (array $post): bool => $post['year'] >= 2019)['slug']); // 'a-this-valtozo'
var_dump(array_find_key($posts, fn (array $post): bool => $post['year'] === 2026));   // 2
var_dump(array_any($posts, fn (array $post): bool => $post['year'] < 2010));          // false
var_dump(array_all($posts, fn (array $post): bool => in_array('php', $post['categories'], true))); // true
var_dump(array_find($posts, fn (array $post): bool => $post['year'] === 1999));       // null
