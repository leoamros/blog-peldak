<?php

use Uri\Rfc3986\Uri;
use Uri\WhatWg\Url;

$uri = new Uri('https://dev.leoamros.com/php-8-5-pipe-operator?utm_source=rss#pipe');
var_dump($uri->getHost(), $uri->getPath(), $uri->getQuery(), $uri->getFragment());

echo $uri->withQuery(null)->withFragment(null)->toString(), PHP_EOL;

$url = new Url('HTTPS://Dev.LEOAMROS.com/../php-8-5');
echo $url->toAsciiString(), PHP_EOL;

// Hibás bemenet: a konstruktor kivételt dob, a parse() null-t ad.
try {
    new Url('nem egy url');
} catch (\Uri\WhatWg\InvalidUrlException $e) {
    echo $e::class, PHP_EOL;
}
var_dump(Url::parse('nem egy url'));
