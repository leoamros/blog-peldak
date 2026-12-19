<?php

// Szándékosan nem fut le: readonly osztályban nem lehet hook.
// Ez fordítási hiba, try/catch-csel nem fogható el.

final readonly class Post
{
    public function __construct(public string $slug) {}

    public string $url {
        get => '/'.$this->slug;
    }
}
