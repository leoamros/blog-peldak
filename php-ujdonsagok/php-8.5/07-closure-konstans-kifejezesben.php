<?php

final class Slugger
{
    public function __construct(
        private Closure $normalize = static function (string $text): string {
            return strtolower(trim($text));
        },
    ) {}

    public function make(string $title): string
    {
        return ($this->normalize)($title);
    }
}

echo new Slugger()->make('  PHP 8.5 '), PHP_EOL; // php 8.5

const TRIMMER = trim(...);

var_dump((TRIMMER)('  trimmer  '));
