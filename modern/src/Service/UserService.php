<?php

namespace App\Service;

use App\Api\Dto\UserDetail;
use App\Api\Dto\UserSummary;
use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;

final class UserService
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<int, UserSummary> */
    public function summaries(string $query = ''): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('u')
            ->from(SfGuardUser::class, 'u')
            ->orderBy('u.username', 'ASC');

        if ('' !== $query) {
            $qb->andWhere('LOWER(u.username) LIKE :query')
                ->setParameter('query', '%' . mb_strtolower($query) . '%');
        }

        return array_map(
            static fn (SfGuardUser $user): UserSummary => new UserSummary(
                (int) $user->getId(),
                $user->getUsername(),
                $user->isActive(),
                $user->isSuperAdmin(),
                $user->mustChangePassword(),
                $user->getRoles(),
            ),
            $qb->getQuery()->getResult(),
        );
    }

    public function find(int $id): ?SfGuardUser
    {
        return $this->em->find(SfGuardUser::class, $id);
    }

    public function detail(SfGuardUser $user): UserDetail
    {
        return new UserDetail(
            (int) $user->getId(),
            $user->getUsername(),
            $user->isActive(),
            $user->isSuperAdmin(),
            $user->mustChangePassword(),
            $user->getRoles(),
        );
    }
}
