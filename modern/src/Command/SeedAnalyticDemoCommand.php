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
    description: 'Carga datos mínimos para probar el certificado analítico del flavor demo',
)]
final class SeedAnalyticDemoCommand extends Command
{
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
            $this->db->executeStatement("INSERT INTO career (plan_name, quantity_years, career_name) VALUES ('Plan 2025', 1, 'Carrera de prueba')");
            $careerId = (int) $this->db->lastInsertId();

            $this->db->executeStatement("INSERT INTO school_year (year, is_active, is_closed) VALUES (2025, 1, 0)");
            $schoolYearId = (int) $this->db->lastInsertId();

            $this->db->executeStatement("INSERT INTO student (global_file_number, person_id) VALUES ('DEMO-001', ?)", [$personId]);
            $studentId = (int) $this->db->lastInsertId();

            $this->db->executeStatement(
                'INSERT INTO career_student (file_number, career_id, student_id, start_year) VALUES (?, ?, ?, 1)',
                ['DEMO-001', $careerId, $studentId],
            );

            $subjects = [
                ['Matemáticas', 'Matemáticas', '8.00'],
                ['Lengua', 'Lengua', '9.00'],
                ['Historia', 'Historia', '7.50'],
            ];

            foreach ($subjects as [$name, $fantasy, $mark]) {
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

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->success("Datos demo cargados. Analítico: /student/$studentId/analytical");

        return Command::SUCCESS;
    }
}
