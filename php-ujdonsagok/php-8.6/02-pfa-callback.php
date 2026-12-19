<?php

$versions = ['8.4', '8.5', '8.6', '8.7', '9.0'];

$supportsPfa = array_filter($versions, version_compare(?, '8.6', '>='));

var_dump($supportsPfa);

function tag(string $name, string $class = 'post', string ...$attrs): string
{
    return "<$name class=\"$class\"" . ($attrs ? ' ' . implode(' ', $attrs) : '') . '>';
}

$div = tag('div', ...);
$card = tag(?, class: 'card');

echo $div(), PHP_EOL, $div('card', 'id="x"'), PHP_EOL, $card('section'), PHP_EOL;
