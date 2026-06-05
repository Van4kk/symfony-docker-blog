<?php

declare(strict_types=1);

namespace App\Service\Blog;

use App\Entity\Post;

class PostSerializer
{
    public function list(Post $post): array
    {
        return [
            'id'       => $post->getId(),
            'title'    => $post->getTitle(),
            'slug'     => $post->getSlug(),
            'excerpt'  => mb_substr($post->getContent(), 0, 200). '..',
            'show_url' => "https://localhost:8443/api/posts/{$post->getId()}/show",
            'category' => $this->category($post),
            'author'   => $this->author($post),
            'created_at' => $post->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $post->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }

    public function detail(Post $post): array
    {
        return [
            'id'         => $post->getId(),
            'title'      => $post->getTitle(),
            'slug'       => $post->getSlug(),
            'content'    => $post->getContent(),
            'category'   => $this->category($post),
            'author'     => $this->author($post),
            'created_at' => $post->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $post->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ];
    }

    private function category(Post $post): array
    {
        return [
            'id'   => $post->getCategory()->getId(),
            'name' => $post->getCategory()->getName(),
            'slug' => $post->getCategory()->getSlug(),
        ];
    }

    private function author(Post $post): array
    {
        return [
            'id' => $post->getAuthor()?->getId(),
            'name' => $post->getAuthor()?->getName(),
        ];
    }
}
