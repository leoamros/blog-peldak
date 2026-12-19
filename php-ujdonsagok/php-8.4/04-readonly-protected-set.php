<?php

class Post
{
    public function __construct(
        public readonly string $slug,
    ) {}
}

class DraftPost extends Post
{
    public function __construct()
    {
        $this->slug = 'piszkozat';
    }
}

try {
    var_dump((new DraftPost())->slug);
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
