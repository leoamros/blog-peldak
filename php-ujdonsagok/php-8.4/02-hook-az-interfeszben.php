<?php

interface HasUrl
{
    public string $url { get; }
}

final class Page implements HasUrl
{
    public function __construct(private string $path) {}

    public string $url {
        get => 'https://dev.leoamros.com/'.$this->path;
    }
}

final readonly class Link implements HasUrl
{
    public function __construct(public string $url) {}
}

foreach ([new Page('php-8-4'), new Link('https://www.php.net/releases/8.4/en.php')] as $item) {
    echo $item->url, PHP_EOL;
}
