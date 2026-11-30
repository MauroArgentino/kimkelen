<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/** Tests funcionales del contrato JSON de Usuarios. */
final class UserApiTest extends WebTestCase
{
    public function testAnonymousListReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/users');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testListReturnsUsersAndIsSearchable(): void
    {
        $client = $this->authenticatedClient('admin');
        $client->request('GET', '/api/users');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertArrayHasKey('data', $body);
        self::assertNotEmpty($body['data']);

        $first = $body['data'][0];
        foreach (['id', 'username', 'isActive', 'isSuperAdmin', 'mustChangePassword', 'roles'] as $key) {
            self::assertArrayHasKey($key, $first);
        }

        $client->request('GET', '/api/users?query=' . urlencode($first['username']));
        self::assertSame(200, $client->getResponse()->getStatusCode());
        self::assertNotEmpty($this->json($client)['data']);

        $client->request('GET', '/api/users?query=usuario-inexistente');
        self::assertSame([], $this->json($client)['data']);
    }

    public function testNonAdminReceives403(): void
    {
        $client = $this->authenticatedClient('preceptor');
        $client->request('GET', '/api/users');

        self::assertSame(403, $client->getResponse()->getStatusCode());
        self::assertSame(403, $this->json($client)['error']['code']);
    }

    public function testShowReturnsUserDetail(): void
    {
        $client = $this->authenticatedClient('admin');
        $client->request('GET', '/api/users');
        $user = $this->json($client)['data'][0] ?? null;

        if (null === $user) {
            self::markTestSkipped('Cargá las fixtures de sfGuard antes de correr los tests.');
        }

        $client->request('GET', '/api/users/' . $user['id']);
        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);

        self::assertSame($user['id'], $body['id']);
        self::assertSame($user['username'], $body['username']);
        self::assertIsArray($body['roles']);
    }

    public function testNotFoundReturns404Json(): void
    {
        $client = $this->authenticatedClient('admin');
        $client->request('GET', '/api/users/999999');

        self::assertSame(404, $client->getResponse()->getStatusCode());
        self::assertSame(404, $this->json($client)['error']['code']);
    }

    public function testLegacyAndMenuExposeThePortedModule(): void
    {
        $client = $this->authenticatedClient('admin');

        $client->request('GET', '/users');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Listado de usuarios', (string) $client->getResponse()->getContent());

        $client->request('GET', '/api/menu');
        $urls = array_column($this->json($client)['items'], 'url');
        self::assertContains('/users', $urls);

        $client->request('GET', '/openapi.json');
        $spec = $this->json($client);
        self::assertArrayHasKey('/api/users', $spec['paths']);
        self::assertArrayHasKey('/api/users/{id}', $spec['paths']);
    }

    private function authenticatedClient(string $username): KernelBrowser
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
