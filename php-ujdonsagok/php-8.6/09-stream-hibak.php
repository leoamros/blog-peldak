<?php

$context = stream_context_create(['stream' => ['error_mode' => StreamErrorMode::Exception]]);

try {
    $config = file_get_contents(__DIR__ . '/nincs-ilyen.json', context: $context);
} catch (StreamException $e) {
    foreach ($e->getErrors() as $error) {
        var_dump($error->code, $error->wrapperName);
        echo $error->message, PHP_EOL;
    }
}
