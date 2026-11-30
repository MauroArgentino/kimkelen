<?php

namespace App\Tests\Controller;

use App\Entity\SfGuardUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SpaTest extends WebTestCase
{
    public function testLegacyStaysTheDefault(): void
    {
        $client = $this->authenticatedClient();
        $client->request('GET', '/app/students/1');

        self::assertResponseRedirects('/student');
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
}
