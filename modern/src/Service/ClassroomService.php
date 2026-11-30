<?php

namespace App\Service;

use App\Api\Dto\ClassroomDetail;
use App\Api\Dto\ClassroomSummary;
use App\Entity\Classroom;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;

final class ClassroomService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly Connection $connection,
    ) {
    }

    /** @return array<int, ClassroomSummary> */
    public function summaries(string $query = ''): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('c')
            ->from(Classroom::class, 'c')
            ->orderBy('c.name', 'ASC');

        if ('' !== $query) {
            $qb->andWhere('LOWER(c.name) LIKE :query')
                ->setParameter('query', '%' . mb_strtolower($query) . '%');
        }

        return array_map(
            static fn (Classroom $classroom): ClassroomSummary => new ClassroomSummary(
                (int) $classroom->getId(),
                $classroom->getName(),
                $classroom->getSeatNumber(),
            ),
            $qb->getQuery()->getResult(),
        );
    }

    public function find(int $id): ?Classroom
    {
        return $this->em->find(Classroom::class, $id);
    }

    public function detail(Classroom $classroom): ClassroomDetail
    {
        return new ClassroomDetail(
            (int) $classroom->getId(),
            $classroom->getName(),
            $classroom->getSeatNumber(),
            $this->resources((int) $classroom->getId()),
        );
    }

    /** @return array<int, string> */
    private function resources(int $classroomId): array
    {
        $names = $this->connection->fetchFirstColumn(
            'SELECT r.name
               FROM classroom_resources cr
               INNER JOIN resources r ON r.id = cr.resource_id
              WHERE cr.classroom_id = :classroom
              ORDER BY r.name',
            ['classroom' => $classroomId],
        );

        return array_map(static fn ($name): string => (string) $name, $names);
    }
}
