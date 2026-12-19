<?php

$title = '  PHP 8.5: a pipe operátor és a többi újdonság  ';

$accents = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ö' => 'o', 'ő' => 'o', 'ú' => 'u', 'ü' => 'u', 'ű' => 'u'];

$slug = $title
    |> trim(...)
    |> mb_strtolower(...)
    |> (fn (string $text): string => strtr($text, $accents))
    |> (fn (string $text): string => preg_replace('/[^a-z0-9]+/', '-', $text))
    |> (fn (string $text): string => trim($text, '-'));

var_dump($slug);

// Ugyanez pipe nélkül, belülről kifelé:
$nested = trim(preg_replace('/[^a-z0-9]+/', '-', strtr(mb_strtolower(trim($title)), $accents)), '-');

var_dump($nested === $slug);
