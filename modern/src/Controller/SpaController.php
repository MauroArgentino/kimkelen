<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/** Publica la SPA compilada en /app sin quitarle el lugar a la vista legacy. */
final class SpaController extends AbstractController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
        #[Autowire('%env(bool:SPA_ENABLED)%')]
        private readonly bool $spaEnabled,
    ) {
    }

    #[Route('/app', name: 'spa_index', methods: ['GET'])]
    #[Route('/app/{route}', name: 'spa_route', methods: ['GET'], requirements: ['route' => '.*'])]
    public function index(): Response
    {
        if (!$this->spaEnabled) {
            return $this->redirectToRoute('student_index');
        }

        $index = $this->projectDir . '/public/spa/index.html';
        if (!is_file($index)) {
            throw new \RuntimeException('Compilá la SPA con: cd frontend && npm run build');
        }

        return new Response(
            (string) file_get_contents($index),
            Response::HTTP_OK,
            ['Content-Type' => 'text/html; charset=UTF-8'],
        );
    }
}
