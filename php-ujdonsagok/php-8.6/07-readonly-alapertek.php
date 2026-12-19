<?php

interface FeedFormat
{
    public string $mimeType { get; }
}

final readonly class AtomFeed implements FeedFormat
{
    public string $mimeType = 'application/atom+xml';

    public function __construct(public string $title) {}
}

var_dump(new AtomFeed('leoamros blog')->mimeType);

// Az alapérték inicializálásnak számít, a konstruktor már nem írhatja felül.
final readonly class RssFeed
{
    public string $mimeType = 'application/rss+xml';

    public function __construct()
    {
        $this->mimeType = 'text/xml';
    }
}

try {
    new RssFeed();
} catch (Error $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}
