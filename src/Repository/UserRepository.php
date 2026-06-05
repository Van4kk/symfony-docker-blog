<?php

namespace App\Repository;

use App\Dto\Blog\AuthorQueryDto;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function paginate(AuthorQueryDto $query): Paginator
    {
        $qb = $this->createQueryBuilder('u')
            ->leftJoin('u.posts', 'p')
            ->addSelect('COUNT(p.id) as HIDDEN postCount')
            ->groupBy('u.id')
            ->orderBy('postCount', 'DESC')
            ->setFirstResult(($query->page - 1) * $query->perPage)
            ->setMaxResults($query->perPage);

        if ($query->search) {
            $qb->andWhere('u.name LIKE :search OR u.email LIKE :search')
               ->setParameter('search', '%' . $query->search . '%');
        }

        return new Paginator($qb->getQuery(), fetchJoinCollection: false);
    }

    public function findWithPostCount(int $id): ?array
    {
        $result = $this->createQueryBuilder('u')
            ->select('u, COUNT(p.id) as postCount')
            ->leftJoin('u.posts', 'p')
            ->where('u.id = :id')
            ->setParameter('id', $id)
            ->groupBy('u.id')
            ->getQuery()
            ->getOneOrNullResult();

        if (!$result) {
            return null;
        }

        return ['user' => $result[0], 'postCount' => (int) $result['postCount']];
    }

    public function authorsWithPostCount(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.name, COUNT(p.id) as postCount')
            ->join('u.posts', 'p')
            ->groupBy('u.id')
            ->orderBy('postCount', 'DESC')
            ->getQuery()
            ->getArrayResult();
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }
        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->flush();
    }
}
