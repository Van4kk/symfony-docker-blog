<?php

declare(strict_types=1);

namespace App\Dto\Blog;

use Symfony\Component\HttpFoundation\Request;

final class AuthorQueryDto
{
    public int $page;
    public int $perPage;
    public ?string $search;

    private function __construct(int $page, int $perPage, ?string $search)
    {
        $this->page    = $page;
        $this->perPage = $perPage;
        $this->search  = $search;
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            page: max(1, $request->query->getInt('page', 1)),
            perPage: min(100, max(1, $request->query->getInt('per_page', 10))),
            search: $request->query->getString('search') ?: null,
        );
    }
}
