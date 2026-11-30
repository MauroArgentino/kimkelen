<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Planes de estudio. */
final class CareerApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/careers');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testListReturnsPlansAndIsSearchable(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/careers');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertArrayHasKey('data', $body);
        self::assertNotEmpty($body['data']);

        $first = $body['data'][0];
        foreach (['id', 'careerName', 'planName', 'quantityYears', 'subjectsCount', 'studentsCount', 'orientations'] as $key) {
            self::assertArrayHasKey($key, $first);
        }
        self::assertIsArray($first['orientations']);

        $client->request('GET', '/api/careers?query=' . urlencode($first['careerName']));
        self::assertSame(200, $client->getResponse()->getStatusCode());
        self::assertNotEmpty($this->json($client)['data']);

        $client->request('GET', '/api/careers?query=plan-inexistente');
        $body = $this->json($client);
        self::assertSame([], $body['data']);
    }

    public function testShowReturnsStudyPlanByYear(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/careers');
        $careerId = $this->json($client)['data'][0]['id'] ?? null;

        if (null === $careerId) {
            self::markTestSkipped('Cargá las fixtures antes de correr los tests.');
        }

        $client->request('GET', '/api/careers/' . $careerId);
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame($careerId, $body['id']);
        self::assertNotSame('', $body['careerName']);
        self::assertNotSame('', $body['planName']);
        self::assertIsArray($body['years']);
        self::assertArrayHasKey('subjects', $body['years'][0]);

        $subjects = array_merge(...array_map(
            static fn (array $year): array => $year['subjects'],
            $body['years'],
        ));

        if ([] !== $subjects) {
            foreach (['id', 'name', 'year', 'isOption', 'correlatives'] as $key) {
                self::assertArrayHasKey($key, $subjects[0]);
            }
            self::assertIsArray($subjects[0]['correlatives']);
        }
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/careers/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(404, $body['error']['code']);
    }

    public function testLegacyAndMenuExposeThePortedModule(): void
    {
        $client = $this->authenticatedClient();

        $client->request('GET', '/careers');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Listado de planes de estudio', (string) $client->getResponse()->getContent());

        $client->request('GET', '/api/menu');
        $urls = array_column($this->json($client)['items'], 'url');
        self::assertContains('/careers', $urls);

        $client->request('GET', '/openapi.json');
        $spec = $this->json($client);
        self::assertArrayHasKey('/api/careers', $spec['paths']);
        self::assertArrayHasKey('/api/careers/{id}', $spec['paths']);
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
