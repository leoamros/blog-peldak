<?php

class Article
{
    public string $slug {
        set {
            if (! preg_match('/^[a-z0-9-]+$/', $value)) {
                throw new InvalidArgumentException("Hibás slug: {$value}");
            }

            $this->slug = $value;
        }
    }

    public string $url {
        get => '/'.$this->slug;
    }

    public function __construct(
        public string $title {
            set => trim($value);
        },
        string $slug,
    ) {
        $this->slug = $slug;
    }
}

$article = new Article('  PHP 8.4 újdonságok ', 'php-8-4');

var_dump($article->title);
var_dump($article->url);

try {
    $article->slug = 'Ékezetes Cím'; // kivételt dob
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(), PHP_EOL;
}

try {
    $article->url = '/mashova';      // Error
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}

// A virtuális $url nem jelenik meg a var_dump()-ban.
var_dump($article);
