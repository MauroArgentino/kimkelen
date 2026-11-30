<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use App\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Alumnos. */
final class StudentApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/students');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
        self::assertNotSame('', $body['error']['message']);
    }

    public function testListIsPaginatedAndSearchable(): void
    {
        $client = $this->authenticatedClient();

        $client->request('GET', '/api/students?limit=1&page=1');
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame(1, $body['page']);
        self::assertSame(1, $body['limit']);
        self::assertGreaterThanOrEqual(1, $body['total']);
        self::assertCount(1, $body['data']);
        self::assertArrayHasKey('globalFileNumber', $body['data'][0]);
        self::assertArrayHasKey('person', $body['data'][0]);
        self::assertArrayHasKey('careers', $body['data'][0]);

        $client->request('GET', '/api/students?query=no-existe-en-la-base');
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame([], $body['data']);
        self::assertSame(0, $body['total']);
        self::assertSame(0, $body['pages']);
    }

    public function testShowReturnsDetail(): void
    {
        $client = $this->authenticatedClient();
        $student = $this->demoStudent();

        $client->request('GET', '/api/students/' . $student->getId());
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame('DEMO-001', $body['globalFileNumber']);
        self::assertSame($student->getId(), $body['id']);
        self::assertNotSame('', $body['person']['firstName']);
        self::assertIsInt($body['approvedSubjectsCount']);
        self::assertIsArray($body['careers']);
    }

    public function testHistoryReturnsStatusAndSubjects(): void
    {
        $client = $this->authenticatedClient();
        $student = $this->demoStudent();

        $client->request('GET', '/api/students/' . $student->getId() . '/history');
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertNotEmpty($body);
        self::assertSame(2025, $body[0]['schoolYear']);
        self::assertSame('Aprobado', $body[0]['statusLabel']);
        self::assertCount(3, $body[0]['subjects']);
        self::assertArrayHasKey('mark', $body[0]['subjects'][0]);
    }

    public function testAnalyticalFollowsCurrentFlavor(): void
    {
        $client = $this->authenticatedClient();
        $student = $this->demoStudent();

        $client->request('GET', '/api/students/' . $student->getId() . '/analytical');
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame('demo', $body['flavor']);
        self::assertSame('DEMO-001', $body['globalFileNumber']);
        self::assertCount(1, $body['result']['years']);
        self::assertCount(3, $body['result']['years'][0]['subjects']);
        self::assertArrayNotHasKey('empty', $body['result']);
        self::assertArrayNotHasKey('complete', $body['result']['years'][0]);
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/students/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(404, $body['error']['code']);
    }

    public function testOpenApiSpecIsPublicAndDocumentsEndpoints(): void
    {
        $client = static::createClient();
        $client->request('GET', '/openapi.json');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $spec = $this->json($client);
        self::assertSame('3.0.3', $spec['openapi']);
        self::assertArrayHasKey('/api/students', $spec['paths']);
        self::assertArrayHasKey('/api/students/{id}/history', $spec['paths']);
        self::assertArrayHasKey('/api/students/{id}/analytical', $spec['paths']);
        self::assertArrayHasKey('/api/menu', $spec['paths']);
    }

    private function authenticatedClient(): KernelBrowser
    {
        $client = static::createClient();
        $user = static::getContainer()->get(EntityManagerInterface::class)
            ->getRepository(SfGuardUser::class)
            ->findOneBy(['username' => 'admin']);

        if (null === $user) {
            self::markTestSkipped('Cargá las fixtures de sfGuard antes de correr los tests.');
        }

        $client->loginUser($user);

        return $client;
    }

    private function demoStudent(): Student
    {
        $student = static::getContainer()->get(EntityManagerInterface::class)
            ->getRepository(Student::class)
            ->findOneBy(['globalFileNumber' => 'DEMO-001']);

        if (null === $student) {
            self::markTestSkipped('Ejecutá app:load-fixtures y app:seed-analytic-demo antes de correr los tests.');
        }

        return $student;
    }

    /** @return array<string, mixed> */
    private function json(KernelBrowser $client): array
    {
        return json_decode(
            (string) $client->getResponse()->getContent(),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );
    }
}
