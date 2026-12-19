<?php

namespace App\Mcp\Tools;

use App\Blog\Post;
use App\Blog\PostRepository;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Keresés a blog cikkei és ütemezett vázlatai között a cím, a leírás és a szöveg alapján. Slugot, címet és dátumot ad vissza.')]
#[IsReadOnly]
class SearchPostsTool extends Tool
{
    public function handle(Request $request, PostRepository $posts): Response
    {
        $validated = $request->validate([
            'query' => 'required|string|min:2|max:100',
            'only_published' => 'boolean',
        ]);

        $needle = mb_strtolower($validated['query']);
        $candidates = ($validated['only_published'] ?? false) ? $posts->all() : $posts->everything();

        $matches = $candidates
            ->filter(fn (Post $post): bool => str_contains(
                mb_strtolower($post->title.' '.$post->description.' '.$post->markdown),
                $needle,
            ))
            ->take(10)
            ->map(fn (Post $post): array => [
                'slug' => $post->slug,
                'title' => $post->title,
                'date' => $post->date->toDateString(),
                'published' => $post->isPublished(),
            ])
            ->values()
            ->all();

        return Response::json($matches);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->description('A keresett szó vagy kifejezés.')
                ->required(),
            'only_published' => $schema->boolean()
                ->description('Csak a megjelent cikkek között keressen-e (alapból a vázlatok is benne vannak).'),
        ];
    }
}
