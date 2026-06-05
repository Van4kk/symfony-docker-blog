<?php

declare(strict_types=1);

namespace App\Service\Blog;

use App\Dto\Blog\PostQueryDto;
use App\Repository\PostRepository;

readonly class PostService
{
    public function __construct(
        private PostRepository $repository,
        private PostSerializer $serializer,
    ) {}

    public function list(PostQueryDto $query): array
    {
        $paginator = $this->repository->paginate($query);
        $total = count($paginator);

        $data = [];
        foreach ($paginator as $post) {
            $data[] = $this->serializer->list($post);
        }

        return [
            'data' => $data,
            'meta' => [
                'total'     => $total,
                'page'      => $query->page,
                'per_page'  => $query->perPage,
                'last_page' => (int) ceil($total / $query->perPage),
                'filters'   => [
                    'search'    => $query->search,
                    'category'  => $query->category,
                    'date_from' => $query->dateFrom?->format('Y-m-d'),
                    'date_to'   => $query->dateTo?->format('Y-m-d'),
                    'sort'      => $query->sortField->value,
                    'order'     => $query->sortOrder->value,
                ],
            ],
        ];
    }

    public function find(int $id): ?array
    {
        $post = $this->repository->find($id);

        if (!$post) {
            return null;
        }

        return $this->serializer->detail($post);
    }
}
