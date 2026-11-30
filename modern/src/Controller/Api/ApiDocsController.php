<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiDocsController extends AbstractController
{
    #[Route('/api-docs', name: 'api_docs')]
    public function index(): Response
    {
        return $this->render('api/docs.html.twig');
    }
}
