<?php

use App\Mcp\Resources\PostResource;
use App\Mcp\Servers\BlogServer;
use App\Mcp\Tools\SearchPostsTool;

test('a szerver felkínálja a keresőeszközt a cikkben szereplő néven', function () {
    BlogServer::tools()->assertRegistered(SearchPostsTool::class);

    expect(app(SearchPostsTool::class)->name())->toBe('search-posts-tool');
});

test('a keresés megtalálja a cikk slugját', function () {
    BlogServer::tool(SearchPostsTool::class, ['query' => 'REM-MEL'])
        ->assertOk()
        ->assertHasNoErrors()
        ->assertSee('"slug":"font-meretezes-rem-mel"')
        ->assertSee('"date":"2015-03-20"')
        ->assertDontSee('laravel-13-cache');
});

test('alapból az ütemezett vázlatok között is keres', function () {
    BlogServer::tool(SearchPostsTool::class, ['query' => 'laravel/mcp'])
        ->assertSee('"slug":"mcp-szerver-epitese-laravelben"')
        ->assertSee('"published":false');
});

test('only_published mellett a vázlatot nem adja vissza', function () {
    BlogServer::tool(SearchPostsTool::class, ['query' => 'laravel/mcp', 'only_published' => true])
        ->assertOk()
        ->assertDontSee('mcp-szerver-epitese-laravelben');
});

test('a túl rövid keresést a validálás visszadobja a modellnek', function () {
    BlogServer::tool(SearchPostsTool::class, ['query' => 'a'])
        ->assertHasErrors(['query']);
});

test('az erőforrás a slug alapján visszaadja a Markdown-szöveget', function () {
    BlogServer::resource(PostResource::class, ['slug' => 'font-meretezes-rem-mel'])
        ->assertOk()
        ->assertSee('A `rem` mértékegység a gyökérelem');
});

test('ismeretlen slugra hibát ad', function () {
    BlogServer::resource(PostResource::class, ['slug' => 'nincs-ilyen'])
        ->assertHasErrors(['Nincs ilyen slugú cikk.']);
});
