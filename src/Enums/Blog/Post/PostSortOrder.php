<?php

declare(strict_types=1);

namespace App\Enums\Blog\Post;

enum PostSortOrder: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
