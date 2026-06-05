<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PostFixtures extends Fixture
{
    private array $categoryNames = [
        'Technology',
        'Travel',
        'Food & Drink',
        'Health',
        'Business',
        'Science',
        'Culture',
    ];

    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // Create authors
        $authors = [];
        foreach (['alice@blog.com', 'bob@blog.com', 'carol@blog.com'] as $email) {
            $user = new User();
            $user->setEmail($email);
            $user->setName(ucfirst(explode('@', $email)[0]));
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            $manager->persist($user);
            $authors[] = $user;
        }

        // Create categories
        $categories = [];
        foreach ($this->categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug($this->slugify($name));
            $manager->persist($category);
            $categories[] = $category;
        }

        $manager->flush();

        // Create posts — first 30 are assigned to authors (10 each), rest are anonymous
        $usedSlugs = [];
        for ($i = 0; $i < 1000; $i++) {
            $title = $faker->sentence(6);
            $slug  = $this->uniqueSlug($this->slugify($title), $usedSlugs);
            $usedSlugs[] = $slug;

            $post = new Post();
            $post->setTitle(rtrim($title, '.'));
            $post->setSlug($slug);
            $post->setContent($faker->paragraphs(4, true));
            $post->setCategory($faker->randomElement($categories));

            $post->setAuthor($faker->randomElement($authors));

            $manager->persist($post);

            if ($i % 100 === 0) {
                $manager->flush();
            }
        }

        $manager->flush();
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    private function uniqueSlug(string $slug, array $used): string
    {
        $original = $slug;
        $i = 1;
        while (in_array($slug, $used)) {
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }
}
