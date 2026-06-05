<?php

namespace App\Controller;

use App\Dto\Blog\PostQueryDto;
use App\Entity\Post;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/blog')]
final class BlogController extends AbstractController
{
    #[Route('', name: 'blog_index')]
    public function index(Request $request, PostRepository $posts, UserRepository $users): Response
    {
        $query = PostQueryDto::fromRequest($request);
        $paginator = $posts->paginate($query);
        $total = count($paginator);

        $user = $this->getUser();

        return $this->render('blog/index.html.twig', [
            'posts'         => $paginator,
            'total'         => $total,
            'page'          => $query->page,
            'lastPage'      => (int) ceil($total / $query->perPage),
            'search'        => $query->search,
            'activeAuthor'  => $query->author,
            'authors'       => $users->authorsWithPostCount(),
            'latestPosts'   => $posts->findLatest(10),
            'myPostCount'   => $user ? $posts->countByAuthor($user) : null,
        ]);
    }

    #[Route('/create', name: 'blog_create', priority: 11)]
    #[IsGranted('ROLE_USER')]
    public function create(
        Request $request,
        CategoryRepository $categories,
        PostRepository $posts,
        EntityManagerInterface $em,
    ): Response {
        $error = null;

        if ($request->isMethod('POST')) {
            $title   = trim($request->request->get('title', ''));
            $content = trim($request->request->get('content', ''));
            $categoryId = $request->request->getInt('category_id');
            $category = $categories->find($categoryId);

            if (!$title || !$content || !$category) {
                $error = 'Title, content and category are required.';
            } else {
                $slug = $this->slugify($title);

                // ensure slug uniqueness
                $existing = $posts->findOneBy(['slug' => $slug]);
                if ($existing) {
                    $slug .= '-' . uniqid();
                }

                $post = new Post();
                $post->setTitle($title);
                $post->setSlug($slug);
                $post->setContent($content);
                $post->setCategory($category);
                $post->setAuthor($this->getUser());

                $em->persist($post);
                $em->flush();

                return $this->redirectToRoute('blog_show', ['slug' => $post->getSlug()]);
            }
        }

        return $this->render('blog/create.html.twig', [
            'categories' => $categories->findAll(),
            'error'      => $error,
        ]);
    }

    #[Route('/_widget/my-posts', name: 'blog_widget_my_posts')]
    public function myPostsWidget(Request $request, PostRepository $posts, UserRepository $users): Response
    {
        $userId = $request->query->getInt('userId') ?: null;

        if ($userId) {
            $user = $users->find($userId);
        } else {
            $user = $this->getUser();
        }

        if (!$user) {
            return new Response('');
        }

        $isOwn = $user === $this->getUser();

        return $this->render('blog/_my_posts_widget.html.twig', [
            'posts'  => $posts->findLatestByAuthor($user, 10),
            'count'  => $posts->countByAuthor($user),
            'author' => $user,
            'isOwn'  => $isOwn,
        ]);
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    #[Route('/{slug}', name: 'blog_show', priority: 10)]
    public function show(string $slug, PostRepository $posts): Response
    {
        $post = $posts->findOneBy(['slug' => $slug]);

        if (!$post) {
            throw $this->createNotFoundException('Post not found.');
        }

        return $this->render('blog/show.html.twig', ['post' => $post]);
    }

    #[Route('/{slug}/edit', name: 'blog_edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(
        string $slug,
        Request $request,
        PostRepository $posts,
        CategoryRepository $categories,
        EntityManagerInterface $em,
    ): Response {
        $post = $posts->findOneBy(['slug' => $slug]);

        if (!$post) {
            throw $this->createNotFoundException('Post not found.');
        }

        if ($post->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You cannot edit this post.');
        }

        if ($request->isMethod('POST')) {
            $post->setTitle($request->request->get('title'));
            $post->setContent($request->request->get('content'));
            $post->setUpdatedAt(new \DateTimeImmutable());

            $categoryId = $request->request->getInt('category_id');
            $category = $categories->find($categoryId);
            if ($category) {
                $post->setCategory($category);
            }

            $em->flush();

            $this->addFlash('success', 'Post updated.');

            return $this->redirectToRoute('blog_show', ['slug' => $post->getSlug()]);
        }

        return $this->render('blog/edit.html.twig', [
            'post'       => $post,
            'categories' => $categories->findAll(),
        ]);
    }
}
