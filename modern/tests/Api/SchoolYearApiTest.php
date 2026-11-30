<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Años lectivos. */
final class SchoolYearApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/school-years');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testListReturnsYearTotals(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/school-years');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertArrayHasKey('data', $body);
        self::assertNotEmpty($body['data']);

        $first = $body['data'][0];
        foreach (['id', 'year', 'isActive', 'isClosed', 'careersCount', 'coursesCount', 'studentsCount'] as $key) {
            self::assertArrayHasKey($key, $first);
        }
        self::assertIsInt($first['careersCount']);
        self::assertIsInt($first['coursesCount']);
        self::assertIsInt($first['studentsCount']);
    }

    public function testShowReturnsCareersAndCourses(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/school-years');
        $list = $this->json($client);
        $yearId = $list['data'][0]['id'] ?? null;

        if (null === $yearId) {
            self::markTestSkipped('Cargá las fixtures antes de correr los tests.');
        }

        $client->request('GET', '/api/school-years/' . $yearId);
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame($yearId, $body['id']);
        self::assertIsArray($body['careers']);
        self::assertIsArray($body['courses']);

        if ([] !== $body['careers']) {
            self::assertArrayHasKey('careerName', $body['careers'][0]);
            self::assertArrayHasKey('planName', $body['careers'][0]);
            self::assertArrayHasKey('isProcessed', $body['careers'][0]);
        }
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/school-years/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(404, $body['error']['code']);
    }

    public function testLegacyAndMenuExposeThePortedModule(): void
    {
        $client = $this->authenticatedClient();

        $client->request('GET', '/school-years');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Listado de años lectivos', (string) $client->getResponse()->getContent());

        $client->request('GET', '/api/menu');
        $urls = array_column($this->json($client)['items'], 'url');
        self::assertContains('/school-years', $urls);

        $client->request('GET', '/openapi.json');
        $spec = $this->json($client);
        self::assertArrayHasKey('/api/school-years', $spec['paths']);
        self::assertArrayHasKey('/api/school-years/{id}', $spec['paths']);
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
