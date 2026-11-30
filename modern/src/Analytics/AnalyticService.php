<?php

namespace App\Analytics;

use App\Entity\Student;
use App\Entity\StudentApprovedCareerSubject;
use App\Flavor\FlavorRegistry;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Equivalente moderno de AnalyticalBehaviourFactory + la consulta del action
 * executeAnalytical del legacy.
 */
final class AnalyticService
{
    /** @var array<string, class-string<AbstractAnalyticBehaviour>> */
    private const BEHAVIOURS = [
        'demo' => DemoAnalyticBehaviour::class,
        'cnba' => CnbaAnalyticBehaviour::class,
        'bba' => BbaAnalyticBehaviour::class,
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly FlavorRegistry $flavors,
    ) {
    }

    public function behaviourFor(Student $student): AbstractAnalyticBehaviour
    {
        $class = self::BEHAVIOURS[$this->flavors->currentName()] ?? DefaultAnalyticBehaviour::class;

        return new $class($student);
    }

    /** @return array<int, StudentApprovedCareerSubject> */
    public function approvedSubjects(Student $student): array
    {
        return $this->em->getRepository(StudentApprovedCareerSubject::class)
            ->createQueryBuilder('sacs')
            ->addSelect('sy', 'cs', 's')
            ->join('sacs.schoolYear', 'sy')
            ->join('sacs.careerSubject', 'cs')
            ->join('cs.subject', 's')
            ->where('sacs.student = :student')
            ->setParameter('student', $student)
            ->orderBy('sy.year', 'ASC')
            ->addOrderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function resultFor(Student $student): AnalyticResult
    {
        return $this->behaviourFor($student)->process($this->approvedSubjects($student));
    }
}
