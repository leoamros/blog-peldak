<?php

// A cikk nem mutatja a MarkdownRenderer osztályt, ez egy egyszerű változat a futtatáshoz.
class MarkdownRenderer
{
    /** @var list<string> */
    public array $languages;

    public function __construct()
    {
        echo '[a konstruktor most fut le]', PHP_EOL;
        $this->languages = ['php', 'js', 'css'];
    }

    public function render(string $text): string
    {
        return '<p>'.$text.'</p>';
    }
}

$reflector = new ReflectionClass(MarkdownRenderer::class);

$renderer = $reflector->newLazyGhost(function (MarkdownRenderer $ghost): void {
    $ghost->__construct();
});

echo 'Létrejött a ghost', PHP_EOL;
echo $renderer->render('szia'), PHP_EOL;
echo count($renderer->languages), ' nyelv', PHP_EOL;
