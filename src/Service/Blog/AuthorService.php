<?php

declare(strict_types=1);

namespace App\Service\Blog;

use App\Dto\Blog\AuthorQueryDto;
use App\Dto\Blog\PostQueryDto;
use App\Repository\PostRepository;
use App\Repository\UserRepository;

readonly class AuthorService
{
    public function __construct(
        private UserRepository $userRepository,
        private PostRepository $postRepository,
        private AuthorSerializer $authorSerializer,
        private PostSerializer $postSerializer,
    ) {}

    public function list(AuthorQueryDto $query): array
    {
        $paginator = $this->userRepository->paginate($query);
        $total = count($paginator);

        $data = [];
        foreach ($paginator as $author) {
            $postCount = $author->getPosts()->count();
            $data[] = $this->authorSerializer->list($author, $postCount);
        }

        return [
            'data' => $data,
            'meta' => [
                'total'     => $total,
                'page'      => $query->page,
                'per_page'  => $query->perPage,
                'last_page' => (int) ceil($total / $query->perPage),
                'search'    => $query->search,
            ],
        ];
    }

    public function find(int $id): ?array
    {
        $result = $this->userRepository->findWithPostCount($id);

        if (!$result) {
            return null;
        }

        return $this->authorSerializer->detail($result['user'], $result['postCount']);
    }

    public function findPosts(int $id, PostQueryDto $query): ?array
    {
        $author = $this->userRepository->find($id);

        if (!$author) {
            return null;
        }

        $query->author = $author->getName();
        $paginator = $this->postRepository->paginate($query);
        $total = count($paginator);

        $data = [];
        foreach ($paginator as $post) {
            $data[] = $this->postSerializer->list($post);
        }

        return [
            'data' => $data,
            'meta' => [
                'total'     => $total,
                'page'      => $query->page,
                'per_page'  => $query->perPage,
                'last_page' => (int) ceil($total / $query->perPage),
            ],
        ];
    }
}
