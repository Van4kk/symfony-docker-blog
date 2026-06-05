<?php

namespace App\Repository;

use App\Dto\Blog\PostQueryDto;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class PostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }

    public function paginate(PostQueryDto $query): Paginator
    {
        $sortFieldMap = [
            'created_at' => 'p.createdAt',
            'title'      => 'p.title',
        ];

        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->orderBy($sortFieldMap[$query->sortField->value], strtoupper($query->sortOrder->value))
            ->setFirstResult(($query->page - 1) * $query->perPage)
            ->setMaxResults($query->perPage);

        if ($query->search) {
            $qb->andWhere('p.title LIKE :search OR p.content LIKE :search')
               ->setParameter('search', '%' . $query->search . '%');
        }

        if ($query->category) {
            $qb->andWhere('c.slug = :category')
               ->setParameter('category', $query->category);
        }

        if ($query->author) {
            $qb->leftJoin('p.author', 'a')
               ->andWhere('a.name = :author')
               ->setParameter('author', $query->author);
        }

        if ($query->dateFrom) {
            $qb->andWhere('p.createdAt >= :dateFrom')
               ->setParameter('dateFrom', $query->dateFrom);
        }

        if ($query->dateTo) {
            $qb->andWhere('p.createdAt <= :dateTo')
               ->setParameter('dateTo', $query->dateTo);
        }

        return new Paginator($qb->getQuery());
    }

    public function findLatestByAuthor(User $user, int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.author = :user')
            ->setParameter('user', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findLatest(int $limit = 10): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.author', 'a')
            ->addSelect('a')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countByAuthor(User $user): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.author = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
