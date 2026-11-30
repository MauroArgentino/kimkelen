<?php

namespace App\Service;

use App\Entity\CareerStudent;
use App\Entity\Student;
use App\Entity\StudentApprovedCareerSubject;
use App\Entity\StudentCareerSchoolYear;
use Doctrine\ORM\EntityManagerInterface;

/** Consultas del módulo Alumnos que antes vivían en los Peer del legacy. */
final class StudentService
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<int, Student> */
    public function search(?string $query): array
    {
        $qb = $this->em->getRepository(Student::class)
            ->createQueryBuilder('s')
            ->addSelect('p')
            ->join('s.person', 'p')
            ->orderBy('p.lastname', 'ASC')
            ->addOrderBy('p.firstname', 'ASC');

        if ($query) {
            $qb->andWhere('p.lastname LIKE :q OR p.firstname LIKE :q OR s.globalFileNumber LIKE :q OR p.identificationNumber LIKE :q')
                ->setParameter('q', '%' . $query . '%');
        }

        /** @var array<int, Student> $students */
        $students = $qb->getQuery()->getResult();

        return $students;
    }

    /** @return array<int, CareerStudent> */
    public function careerStudents(Student $student): array
    {
        return $this->em->getRepository(CareerStudent::class)
            ->createQueryBuilder('cs')
            ->addSelect('c')
            ->join('cs.career', 'c')
            ->where('cs.student = :student')
            ->setParameter('student', $student)
            ->orderBy('cs.startYear', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return array<int, StudentCareerSchoolYear> */
    public function history(Student $student): array
    {
        return $this->em->getRepository(StudentCareerSchoolYear::class)
            ->createQueryBuilder('scsy')
            ->addSelect('csy', 'sy', 'c')
            ->join('scsy.careerSchoolYear', 'csy')
            ->join('csy.schoolYear', 'sy')
            ->join('csy.career', 'c')
            ->where('scsy.student = :student')
            ->setParameter('student', $student)
            ->orderBy('sy.year', 'DESC')
            ->getQuery()
            ->getResult();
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

    public function approvedCount(Student $student): int
    {
        return (int) $this->em->getRepository(StudentApprovedCareerSubject::class)
            ->createQueryBuilder('sacs')
            ->select('COUNT(sacs.id)')
            ->where('sacs.student = :student')
            ->setParameter('student', $student)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
