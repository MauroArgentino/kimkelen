<?php

namespace App\Tests\Api;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MenuApiTest extends WebTestCase
{
    public function testAnonymousMenuReturns401Json(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/menu');

        self::assertSame(401, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertSame(401, $body['error']['code']);
    }

    public function testMenuIsDerivedFromLegacyYamlPlusModernEntries(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/api/menu');

        self::assertSame(200, $client->getResponse()->getStatusCode());
        $body = $this->json($client);
        self::assertArrayHasKey('items', $body);
        self::assertNotEmpty($body['items']);

        foreach ($body['items'] as $item) {
            self::assertArrayHasKey('title', $item);
            self::assertArrayHasKey('url', $item);
            self::assertArrayHasKey('section', $item);
            self::assertArrayHasKey('target', $item);
        }

        $urls = array_column($body['items'], 'url');
        self::assertContains('/', $urls);
        self::assertContains('/student', $urls);
        self::assertContains('/flavors', $urls);
        self::assertContains('/student/1/analytical', $urls);
        self::assertContains('/api-docs', $urls);
        self::assertContains('https://github.com/Desarrollo-CeSPI/kimkelen', $urls);

        // Módulos del menú legacy que todavía no están portados.
        self::assertNotContains('@occupation', $urls);
        self::assertNotContains('sfGuardUser/index', $urls);

        $students = null;
        foreach ($body['items'] as $item) {
            if ('/student' === $item['url']) {
                $students = $item;
                break;
            }
        }

        self::assertNotNull($students);
        self::assertSame('Listado de alumnos', $students['title']);
        self::assertSame('Alumnos', $students['section']);
    }

    public function testLegacyLayoutUsesTheSameMenu(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/student');

        self::assertResponseIsSuccessful();
        $html = (string) $client->getResponse()->getContent();
        self::assertStringContainsString('Listado de alumnos', $html);
        self::assertStringContainsString('Kimkëlen moderno', $html);
        self::assertStringNotContainsString('>Administración</span>', $html);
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
