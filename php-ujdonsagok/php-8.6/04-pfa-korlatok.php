<?php

try {
    $split = explode(?);
} catch (ArgumentCountError $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}

try {
    $list = [3, 1, 2];
    $list |> sort(?);
} catch (Error $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}
