<?php

namespace App\Controller;

use App\Flavor\FlavorRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(FlavorRegistry $flavors): Response
    {
        return $this->render('home/index.html.twig', [
            'upstream_version' => '3.10.7',
            'php_version' => PHP_VERSION,
            'app_environment' => $this->getParameter('kernel.environment'),
            'flavor_name' => $flavors->currentName(),
            'flavor' => $flavors->current(),
        ]);
    }
}
