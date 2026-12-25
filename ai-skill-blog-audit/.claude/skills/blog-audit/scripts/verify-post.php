<?php

declare(strict_types=1);

$file = $argv[1] ?? null;

if (! $file || ! file_exists($file)) {
    fwrite(STDERR, "Hiba: a megadott fájl nem található.\n");
    exit(1);
}

$content = file_get_contents($file);
$errors = [];

// A projekt gyökere: scripts -> blog-audit -> skills -> .claude -> gyökér
$root = dirname(__DIR__, 4);

// 1. A description hossza (kb. 110–160 karakter)
if (preg_match('/^description:\s*[\'"](.+?)[\'"]\r?$/m', $content, $matches)) {
    $length = mb_strlen($matches[1]);
    if ($length < 110 || $length > 160) {
        $errors[] = "A description hossza {$length} karakter (110–160 az ajánlott).";
    }
} else {
    $errors[] = 'Hiányzik a description mező a front matterből.';
}

// 2. Belső linkek: a [hivatkozás]: /slug formájú linkdefiníciók (a /category/... és társai nem cikkek)
preg_match_all('/^\[[^\]]+\]:\s*\/([a-z0-9-]+)(?=[\s#]|$)/m', $content, $links);
foreach ($links[1] as $slug) {
    if (! file_exists("{$root}/content/blog/hu/{$slug}.md")) {
        $errors[] = "Törött belső hivatkozás: /{$slug}";
    }
}

if ($errors === []) {
    echo "OK: minden technikai ellenőrzés sikeres.\n";
    exit(0);
}

foreach ($errors as $error) {
    echo "HIBA: {$error}\n";
}
exit(1);
