<?php

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-analytic-demo',
    description: 'Carga datos mínimos para probar analítico, legajo e historia del flavor demo',
)]
final class SeedAnalyticDemoCommand extends Command
{
    private const FILE_NUMBER = 'DEMO-001';

    public function __construct(private readonly Connection $db)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $personId = (int) $this->db->fetchOne('SELECT id FROM person ORDER BY id LIMIT 1');
        if (0 === $personId) {
            $io->error('No hay personas cargadas. Ejecutá primero app:load-fixtures.');

            return Command::FAILURE;
        }

        $this->db->beginTransaction();
        try {
            $studentId = $this->ensureStudent($personId);
            $careerId = (int) $this->db->fetchOne(
                'SELECT career_id FROM career_student WHERE student_id = ? ORDER BY id LIMIT 1',
                [$studentId],
            );
            $schoolYearId = (int) $this->db->fetchOne(
                'SELECT school_year_id FROM student_approved_career_subject WHERE student_id = ? ORDER BY id LIMIT 1',
                [$studentId],
            );

            $careerSchoolYearId = $this->ensureCareerSchoolYear($careerId, $schoolYearId);
            $this->ensureHistoryRecord($studentId, $careerSchoolYearId);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->success(sprintf(
            'Datos demo listos. Analítico: /student/%d/analytical — Historia: /student/%d/history',
            $studentId,
            $studentId,
        ));

        return Command::SUCCESS;
    }

    /** Crea el alumno demo una sola vez; si ya existe lo reutiliza. */
    private function ensureStudent(int $personId): int
    {
        $studentId = (int) $this->db->fetchOne(
            'SELECT id FROM student WHERE global_file_number = ? ORDER BY id LIMIT 1',
            [self::FILE_NUMBER],
        );
        if ($studentId > 0) {
            return $studentId;
        }

        $this->db->executeStatement(
            "INSERT INTO career (plan_name, quantity_years, career_name) VALUES ('Plan 2025', 1, 'Carrera de prueba')",
        );
        $careerId = (int) $this->db->lastInsertId();

        $schoolYearId = (int) $this->db->fetchOne("SELECT id FROM school_year WHERE year = 2025 ORDER BY id LIMIT 1");
        if (0 === $schoolYearId) {
            $this->db->executeStatement('INSERT INTO school_year (year, is_active, is_closed) VALUES (2025, 1, 0)');
            $schoolYearId = (int) $this->db->lastInsertId();
        }

        $this->db->executeStatement(
            'INSERT INTO student (global_file_number, person_id) VALUES (?, ?)',
            [self::FILE_NUMBER, $personId],
        );
        $studentId = (int) $this->db->lastInsertId();

        $this->db->executeStatement(
            'INSERT INTO career_student (file_number, career_id, student_id, start_year) VALUES (?, ?, ?, 1)',
            [self::FILE_NUMBER, $careerId, $studentId],
        );

        foreach ([
            ['Matemáticas', 'Matemáticas', '8.00'],
            ['Lengua', 'Lengua', '9.00'],
            ['Historia', 'Historia', '7.50'],
        ] as [$name, $fantasy, $mark]) {
            $this->db->executeStatement(
                'INSERT INTO subject (name, fantasy_name) VALUES (?, ?)',
                [$name, $fantasy],
            );
            $subjectId = (int) $this->db->lastInsertId();

            $this->db->executeStatement(
                'INSERT INTO career_subject (year, career_id, subject_id) VALUES (1, ?, ?)',
                [$careerId, $subjectId],
            );
            $careerSubjectId = (int) $this->db->lastInsertId();

            $this->db->executeStatement(
                'INSERT INTO student_approved_career_subject (mark, career_subject_id, student_id, school_year_id, updated_at) VALUES (?, ?, ?, ?, NOW())',
                [$mark, $careerSubjectId, $studentId, $schoolYearId],
            );
        }

        return $studentId;
    }

    private function ensureCareerSchoolYear(int $careerId, int $schoolYearId): int
    {
        $subjectConfigurationId = (int) $this->db->fetchOne('SELECT id FROM subject_configuration ORDER BY id LIMIT 1');
        if (0 === $subjectConfigurationId) {
            $this->db->executeStatement(
                'INSERT INTO subject_configuration (course_marks, course_examination_count, attendance_type) VALUES (3, 2, 1)',
            );
            $subjectConfigurationId = (int) $this->db->lastInsertId();
        }

        $careerSchoolYearId = (int) $this->db->fetchOne(
            'SELECT id FROM career_school_year WHERE career_id = ? AND school_year_id = ? ORDER BY id LIMIT 1',
            [$careerId, $schoolYearId],
        );
        if ($careerSchoolYearId > 0) {
            return $careerSchoolYearId;
        }

        $this->db->executeStatement(
            'INSERT INTO career_school_year (is_processed, school_year_id, career_id, subject_configuration_id) VALUES (1, ?, ?, ?)',
            [$schoolYearId, $careerId, $subjectConfigurationId],
        );

        return (int) $this->db->lastInsertId();
    }

    private function ensureHistoryRecord(int $studentId, int $careerSchoolYearId): void
    {
        $exists = $this->db->fetchOne(
            'SELECT id FROM student_career_school_year WHERE student_id = ? AND career_school_year_id = ? LIMIT 1',
            [$studentId, $careerSchoolYearId],
        );
        if ($exists) {
            return;
        }

        $this->db->executeStatement(
            'INSERT INTO student_career_school_year (career_school_year_id, student_id, year, status, is_processed, created_at) VALUES (?, ?, 1, 1, 1, NOW())',
            [$careerSchoolYearId, $studentId],
        );
    }
}
