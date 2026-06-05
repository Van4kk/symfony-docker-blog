<?php

declare(strict_types=1);

namespace App\Enums\Blog\Post;

enum PostFilters: string
{
    case Search = 'search';

    case Category = 'category';
}
