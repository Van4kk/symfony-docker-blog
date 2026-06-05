<?php

declare(strict_types=1);

namespace App\Dto\Blog;

use App\Enums\Blog\Post\PostSortField;
use App\Enums\Blog\Post\PostSortOrder;
use Symfony\Component\HttpFoundation\Request;

final class PostQueryDto
{
    public int $page;
    public int $perPage;
    public ?string $search;
    public ?string $category;
    public ?string $author;
    public ?\DateTimeImmutable $dateFrom;
    public ?\DateTimeImmutable $dateTo;
    public PostSortField $sortField;
    public PostSortOrder $sortOrder;

    private function __construct(
        int $page,
        int $perPage,
        ?string $search,
        ?string $category,
        ?string $author,
        ?\DateTimeImmutable $dateFrom,
        ?\DateTimeImmutable $dateTo,
        PostSortField $sortField,
        PostSortOrder $sortOrder,
    ) {
        $this->page = $page;
        $this->perPage = $perPage;
        $this->search = $search;
        $this->category = $category;
        $this->author = $author;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->sortField = $sortField;
        $this->sortOrder = $sortOrder;
    }

    public static function fromRequest(Request $request): self
    {
        $dateFrom = $request->query->get('date_from');
        $dateTo = $request->query->get('date_to');

        return new self(
            page: max(1, $request->query->getInt('page', 1)),
            perPage: min(100, max(1, $request->query->getInt('per_page', 10))),
            search: $request->query->getString('search') ?: null,
            category: $request->query->getString('category') ?: null,
            author: $request->query->getString('author') ?: null,
            dateFrom: $dateFrom ? new \DateTimeImmutable($dateFrom) : null,
            dateTo: $dateTo ? new \DateTimeImmutable($dateTo) : null,
            sortField: PostSortField::tryFrom($request->query->getString('sort')) ?? PostSortField::CreatedAt,
            sortOrder: PostSortOrder::tryFrom(strtolower($request->query->getString('order'))) ?? PostSortOrder::Desc,
        );
    }
}
