<?php

namespace App\Controller;

use App\Dto\Blog\AuthorQueryDto;
use App\Dto\Blog\PostQueryDto;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/authors')]
final class AuthorController extends AbstractController
{
    #[Route('', name: 'authors_index')]
    public function index(Request $request, UserRepository $users): Response
    {
        $query = AuthorQueryDto::fromRequest($request);
        $paginator = $users->paginate($query);
        $total = count($paginator);

        return $this->render('author/index.html.twig', [
            'authors'  => $paginator,
            'total'    => $total,
            'page'     => $query->page,
            'lastPage' => (int) ceil($total / $query->perPage),
            'search'   => $query->search,
        ]);
    }

    #[Route('/{id}', name: 'author_show', requirements: ['id' => '\d+'])]
    public function show(int $id, Request $request, UserRepository $users, PostRepository $posts): Response
    {
        $author = $users->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Author not found.');
        }

        $query = PostQueryDto::fromRequest($request);
        $query->author = $author->getName();
        $paginator = $posts->paginate($query);
        $total = count($paginator);

        return $this->render('author/show.html.twig', [
            'author'   => $author,
            'posts'    => $paginator,
            'total'    => $total,
            'page'     => $query->page,
            'lastPage' => (int) ceil($total / $query->perPage),
            'search'   => $query->search,
        ]);
    }
}
