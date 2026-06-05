<?php

declare(strict_types=1);

namespace App\Enums\Blog\Post;

enum PostSortField: string
{
    case CreatedAt = 'created_at';
    case Title = 'title';
}
