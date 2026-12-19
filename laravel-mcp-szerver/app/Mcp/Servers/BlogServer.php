<?php

namespace App\Mcp\Servers;

use App\Mcp\Resources\PostResource;
use App\Mcp\Tools\SearchPostsTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Leoamros blog')]
#[Version('1.0.0')]
#[Instructions('A blog cikkeinek keresése és olvasása. Belső link előtt mindig keresd meg a cikk pontos slugját.')]
class BlogServer extends Server
{
    protected array $tools = [
        SearchPostsTool::class,
    ];

    protected array $resources = [
        PostResource::class,
    ];

    protected array $prompts = [];
}
