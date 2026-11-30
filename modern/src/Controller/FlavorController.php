<?php

namespace App\Controller;

use App\Flavor\FlavorRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FlavorController extends AbstractController
{
    #[Route('/flavors', name: 'flavors')]
    public function index(FlavorRegistry $registry): Response
    {
        return $this->render('flavor/index.html.twig', [
            'flavors' => $registry->all(),
            'current' => $registry->currentName(),
        ]);
    }

    #[Route('/flavors/{name}', name: 'flavor_show')]
    public function show(string $name, FlavorRegistry $registry): Response
    {
        if (!$registry->exists($name)) {
            throw $this->createNotFoundException(sprintf('No existe el flavor "%s".', $name));
        }

        return $this->render('flavor/show.html.twig', [
            'name' => $name,
            'flavor' => $registry->get($name),
            'is_current' => $name === $registry->currentName(),
        ]);
    }
}
