<?php

final class Post
{
    public private(set) string $slug = 'php-8-6-ujdonsagok';
    public readonly string $title;
    public string $excerpt { get => 'Rövid kivonat'; }
}

$post = new Post();

foreach (['slug', 'title', 'excerpt'] as $name) {
    $property = new ReflectionProperty(Post::class, $name);
    printf("%-8s olvasható: %-4s írható: %s\n", $name,
        $property->isReadable(null, $post) ? 'igen' : 'nem',
        $property->isWritable(null, $post) ? 'igen' : 'nem');
}

// Az osztályon belüli scope-ból a $slug már írható:
var_dump((new ReflectionProperty(Post::class, 'slug'))->isWritable(Post::class, $post));
