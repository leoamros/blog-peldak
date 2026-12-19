<?php

use Time\Duration;

$timeout = Duration::fromMilliseconds(1500);
var_dump($timeout->seconds, $timeout->nanoseconds);

$delay = Duration::fromSeconds(1)->add(Duration::fromMilliseconds(100)->multiplyBy(2 ** 3));
var_dump($delay->seconds, $delay->nanoseconds, $delay < Duration::fromSeconds(2));

try {
    Duration::fromIso8601DurationString('P1M');
} catch (Time\TimeException $e) {
    echo $e::class, ': ', $e->getMessage(), PHP_EOL;
}

// A csak időrészt tartalmazó forma működik:
var_dump(Duration::fromIso8601DurationString('PT1M30S')->seconds);

// Összehasonlítható, így a clamp() is megy vele:
var_dump(clamp($timeout, Duration::fromSeconds(2), Duration::fromSeconds(5))->seconds);
