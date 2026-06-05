<?php

namespace App\Controller\Api;

use App\Dto\Blog\AuthorQueryDto;
use App\Dto\Blog\PostQueryDto;
use App\Service\Blog\AuthorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/authors')]
final class AuthorController extends AbstractController
{
    public function __construct(private readonly AuthorService $authorService) {}

    #[Route('', name: 'api_authors', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->json(
            $this->authorService->list(AuthorQueryDto::fromRequest($request))
        );
    }

    #[Route('/{id}', name: 'api_author_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $author = $this->authorService->find($id);

        if (!$author) {
            return $this->json(['error' => 'Author not found.'], 404);
        }

        return $this->json(['data' => $author]);
    }

    #[Route('/{id}/posts', name: 'api_author_posts', methods: ['GET'])]
    public function posts(int $id, Request $request): JsonResponse
    {
        $result = $this->authorService->findPosts($id, PostQueryDto::fromRequest($request));

        if (!$result) {
            return $this->json(['error' => 'Author not found.'], 404);
        }

        return $this->json($result);
    }
}
