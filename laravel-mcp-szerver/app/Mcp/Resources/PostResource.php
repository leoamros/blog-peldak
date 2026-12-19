<?php

namespace App\Mcp\Resources;

use App\Blog\PostRepository;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Contracts\HasUriTemplate;
use Laravel\Mcp\Server\Resource;
use Laravel\Mcp\Support\UriTemplate;

#[Description('Egy blogcikk Markdown-szövege a slugja alapján.')]
#[MimeType('text/markdown')]
class PostResource extends Resource implements HasUriTemplate
{
    public function uriTemplate(): UriTemplate
    {
        return new UriTemplate('blog://posts/{slug}');
    }

    public function handle(Request $request, PostRepository $posts): Response
    {
        $post = $posts->everything()->get($request->get('slug'));

        if ($post === null) {
            return Response::error('Nincs ilyen slugú cikk.');
        }

        return Response::text($post->markdown);
    }
}
