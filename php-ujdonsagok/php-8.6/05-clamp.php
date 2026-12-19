<?php

$page = (int) '-3';

var_dump(clamp($page, 1, 12), clamp(250, min: 1, max: 100), clamp('m', 'a', 'f'), clamp(4.5, 1, 3));

try {
    clamp(5, 10, 1);
} catch (ValueError $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}

try {
    clamp(5, NAN, 10);
} catch (ValueError $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}
