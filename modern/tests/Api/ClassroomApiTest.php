<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Aulas. */
final class ClassroomApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/classrooms');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testListReturnsClassroomsAndIsSearchable(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/classrooms');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertArrayHasKey('data', $body);
        self::assertNotEmpty($body['data']);

        $first = $body['data'][0];
        foreach (['id', 'name', 'seatNumber'] as $key) {
            self::assertArrayHasKey($key, $first);
        }

        $client->request('GET', '/api/classrooms?query=' . urlencode($first['name']));
        self::assertSame(200, $client->getResponse()->getStatusCode());
        self::assertNotEmpty($this->json($client)['data']);

        $client->request('GET', '/api/classrooms?query=aula-inexistente');
        self::assertSame([], $this->json($client)['data']);
    }

    public function testShowReturnsClassroomResources(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/classrooms');
        $classroom = $this->json($client)['data'][0] ?? null;

        if (null === $classroom) {
            self::markTestSkipped('Cargá las fixtures antes de correr los tests.');
        }

        $client->request('GET', '/api/classrooms/' . $classroom['id']);
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame($classroom['id'], $body['id']);
        self::assertSame($classroom['name'], $body['name']);
        self::assertIsArray($body['resources']);
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/classrooms/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        self::assertSame(404, $this->json($client)['error']['code']);
    }

    public function testLegacyAndMenuExposeThePortedModule(): void
    {
        $client = $this->authenticatedClient('admin');

        $client->request('GET', '/classrooms');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Listado de aulas', (string) $client->getResponse()->getContent());

        $client->request('GET', '/api/menu');
        $urls = array_column($this->json($client)['items'], 'url');
        self::assertContains('/classrooms', $urls);

        $client->request('GET', '/openapi.json');
        $spec = $this->json($client);
        self::assertArrayHasKey('/api/classrooms', $spec['paths']);
        self::assertArrayHasKey('/api/classrooms/{id}', $spec['paths']);
    }

    public function testNonAdminCanOpenClassroomsByUrl(): void
    {
        $client = $this->authenticatedClient('preceptor');

        $client->request('GET', '/classrooms');
        self::assertResponseIsSuccessful();

        $client->request('GET', '/api/classrooms');
        self::assertSame(200, $client->getResponse()->getStatusCode());
    }

    private function authenticatedClient(string $username = 'preceptor'): KernelBrowser
    {
        $client = static::createClient();
        $user = static::getContainer()->get(EntityManagerInterface::class)
            ->getRepository(SfGuardUser::class)
            ->findOneBy(['username' => $username]);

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
