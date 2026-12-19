<?php

// Mindhárom sor külön try-ban, mert 8.6-on mindegyik kivételt dob.
$examples = [
    fn () => array_filter([1, 0, 2], null, 3),
    fn () => getenv("APP_KEY\0x"),
    fn () => file_exists("config.php\0.jpg"),
];

foreach ($examples as $example) {
    try {
        var_dump($example());
    } catch (ValueError $e) {
        echo $e::class, ': ', $e->getMessage(), PHP_EOL;
    }
}
