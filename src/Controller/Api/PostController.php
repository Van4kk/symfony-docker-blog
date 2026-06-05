<?php

namespace App\Controller\Api;

use App\Dto\Blog\PostQueryDto;
use App\Service\Blog\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/posts')]
final class PostController extends AbstractController
{
    public function __construct(private readonly PostService $postService) {}

    #[Route('', name: 'api_posts', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->json(
            $this->postService->list(PostQueryDto::fromRequest($request))
        );
    }

    #[Route('/{id}/show', name: 'api_post_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $post = $this->postService->find($id);

        if (!$post) {
            return $this->json(['error' => 'Post not found.'], 404);
        }

        return $this->json(['data' => $post]);
    }
}
