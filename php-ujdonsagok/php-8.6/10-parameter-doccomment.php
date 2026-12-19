<?php

final class PostRepository
{
    public function find(
        /** A cikk slugja, ékezet nélkül, kötőjelekkel */
        string $slug,
        /** Archivált cikket is visszaadjon-e */
        bool $withArchived = false,
    ): ?array {
        return null;
    }
}

var_dump((new ReflectionParameter([PostRepository::class, 'find'], 'slug'))->getDocComment());
