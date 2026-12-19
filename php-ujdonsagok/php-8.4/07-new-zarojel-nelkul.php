<?php

// A cikk nem mutatja a Slugger osztályt, ez egy egyszerű változat a futtatáshoz.
class Slugger
{
    public function make(string $text): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
    }
}

echo new Slugger()->make(' Property Hooks '), PHP_EOL; // property-hooks
