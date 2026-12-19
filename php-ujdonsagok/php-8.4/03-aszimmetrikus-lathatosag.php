<?php

class Counter
{
    public private(set) int $views = 0;

    /** @var list<string> */
    public private(set) array $tags = [];

    public function view(): void
    {
        $this->views++;
    }

    public function tag(string $tag): void
    {
        $this->tags[] = $tag;
    }
}

$counter = new Counter();
$counter->view();
$counter->view();
$counter->tag('php');

echo $counter->views, PHP_EOL;      // 2

try {
    $counter->views = 1000;    // Error
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}

try {
    $counter->tags[] = 'hack'; // Error
} catch (Error $e) {
    echo $e->getMessage(), PHP_EOL;
}
