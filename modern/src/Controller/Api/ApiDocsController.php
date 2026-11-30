<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiDocsController extends AbstractController
{
    #[Route('/api-docs', name: 'api_docs')]
    public function index(): Response
    {
        return $this->render('api/docs.html.twig');
    }

    /**
     * En producción lo sirve directamente el servidor web; esta ruta evita que
     * el test client y un front controller sin rewrite devuelvan 404.
     */
    #[Route('/openapi.json', name: 'api_openapi')]
    public function openApi(): JsonResponse
    {
        $path = $this->getParameter('kernel.project_dir') . '/public/openapi.json';
        $spec = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        return new JsonResponse($spec);
    }
}
