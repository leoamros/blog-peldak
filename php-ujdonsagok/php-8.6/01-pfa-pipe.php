<?php

$title = '  PHP 8.6: részleges függvényalkalmazás, clamp() és ami eltörhet  ';

$accents = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ö' => 'o', 'ő' => 'o', 'ú' => 'u', 'ü' => 'u', 'ű' => 'u'];

$slug = $title
    |> trim(...)
    |> mb_strtolower(...)
    |> strtr(?, $accents)
    |> preg_replace('/[^a-z0-9]+/', '-', ?)
    |> trim(?, '-');

var_dump($slug);
