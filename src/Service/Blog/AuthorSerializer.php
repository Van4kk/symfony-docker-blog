<?php

declare(strict_types=1);

namespace App\Service\Blog;

use App\Entity\User;

class AuthorSerializer
{
    public function list(User $author, int $postCount): array
    {
        return [
            'id'           => $author->getId(),
            'name'         => $author->getName(),
            'email'        => $author->getEmail(),
            'post_count'   => $postCount,
            'member_since' => $author->getCreatedAt()->format('Y-m-d'),
        ];
    }

    public function detail(User $author, int $postCount): array
    {
        return [
            'id'           => $author->getId(),
            'name'         => $author->getName(),
            'email'        => $author->getEmail(),
            'post_count'   => $postCount,
            'member_since' => $author->getCreatedAt()->format('Y-m-d'),
        ];
    }
}
