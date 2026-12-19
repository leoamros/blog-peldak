<?php

try {
    'a,b' |> explode(...);
} catch (ArgumentCountError $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}

try {
    $list = [3, 1, 2];
    $result = $list |> sort(...);
} catch (Error $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}
