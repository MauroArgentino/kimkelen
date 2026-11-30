<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Materias. */
final class SubjectApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/subjects');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testListReturnsSubjectsAndIsSearchable(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/subjects');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertArrayHasKey('data', $body);
        self::assertNotEmpty($body['data']);

        $first = $body['data'][0];
        foreach (['id', 'name', 'fantasyName', 'plansCount', 'coursesCount'] as $key) {
            self::assertArrayHasKey($key, $first);
        }

        $client->request('GET', '/api/subjects?query=' . urlencode($first['name']));
        self::assertSame(200, $client->getResponse()->getStatusCode());
        self::assertNotEmpty($this->json($client)['data']);

        $client->request('GET', '/api/subjects?query=materia-inexistente');
        self::assertSame([], $this->json($client)['data']);
    }

    public function testShowReturnsPlansThatIncludeTheSubject(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/subjects');
        $subjectId = $this->json($client)['data'][0]['id'] ?? null;

        if (null === $subjectId) {
            self::markTestSkipped('Cargá las fixtures antes de correr los tests.');
        }

        $client->request('GET', '/api/subjects/' . $subjectId);
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame($subjectId, $body['id']);
        self::assertNotSame('', $body['name']);
        self::assertNotSame('', $body['fantasyName']);
        self::assertIsArray($body['plans']);
        self::assertSame(count($body['plans']), $body['plansCount']);

        if ([] !== $body['plans']) {
            foreach (['careerId', 'careerName', 'planName', 'year'] as $key) {
                self::assertArrayHasKey($key, $body['plans'][0]);
            }
        }
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/subjects/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(404, $body['error']['code']);
    }

    public function testLegacyAndMenuExposeThePortedModule(): void
    {
        $client = $this->authenticatedClient();

        $client->request('GET', '/subjects');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Listado de Materias', (string) $client->getResponse()->getContent());

        $client->request('GET', '/api/menu');
        $urls = array_column($this->json($client)['items'], 'url');
        self::assertContains('/subjects', $urls);

        $client->request('GET', '/openapi.json');
        $spec = $this->json($client);
        self::assertArrayHasKey('/api/subjects', $spec['paths']);
        self::assertArrayHasKey('/api/subjects/{id}', $spec['paths']);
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
