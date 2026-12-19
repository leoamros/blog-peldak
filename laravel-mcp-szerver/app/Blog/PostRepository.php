<?php

namespace App\Blog;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

/**
 * A cikkeket a content/blog/*.md fájlokból olvassa (adatbázis nélkül).
 * A fájl neve a slug, az elején egyszerű front matter: title, description, date.
 */
class PostRepository
{
    /**
     * A megjelent cikkek, a legújabb elöl, slug szerint kulcsolva.
     *
     * @return Collection<string, Post>
     */
    public function all(): Collection
    {
        return $this->everything()->filter(fn (Post $post): bool => $post->isPublished());
    }

    /**
     * Minden cikk, az ütemezett vázlatokkal együtt, a legújabb elöl, slug szerint kulcsolva.
     *
     * @return Collection<string, Post>
     */
    public function everything(): Collection
    {
        return collect(File::glob(base_path('content/blog/*.md')))
            ->map(fn (string $path): Post => $this->parse($path))
            ->sortByDesc(fn (Post $post): string => $post->date->toDateString())
            ->keyBy('slug');
    }

    private function parse(string $path): Post
    {
        $contents = str_replace("\r\n", "\n", File::get($path));

        // shortcut: csak egysoros "kulcs: érték" front matter, a valódi blog a symfony/yaml-t használja.
        preg_match('/\A---\n(.*?)\n---\n(.*)\z/s', $contents, $parts);
        preg_match_all('/^(\w+):\s*(.*)$/m', $parts[1] ?? '', $lines, PREG_SET_ORDER);
        $meta = collect($lines)->mapWithKeys(fn (array $line): array => [$line[1] => trim($line[2], " '\"")]);

        return new Post(
            slug: basename($path, '.md'),
            title: $meta->get('title', ''),
            description: $meta->get('description', ''),
            date: CarbonImmutable::parse($meta->get('date')),
            markdown: ltrim($parts[2] ?? $contents),
        );
    }
}
