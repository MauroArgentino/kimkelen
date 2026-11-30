<?php

namespace App\Controller\Api;

use App\Api\Dto\MenuItemDto;
use App\Api\Dto\MenuResponse;
use App\Menu\MenuService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class MenuApiController extends AbstractController
{
    #[Route('/menu', name: 'api_menu', methods: ['GET'])]
    public function index(MenuService $menu): Response
    {
        if (null === $this->getUser()) {
            return new JsonResponse(
                ['error' => ['code' => Response::HTTP_UNAUTHORIZED, 'message' => 'Se requiere una sesión autenticada.']],
                Response::HTTP_UNAUTHORIZED,
            );
        }

        $items = array_map(
            static fn ($item): MenuItemDto => new MenuItemDto(
                $item->title,
                $item->url,
                $item->section,
                $item->target,
            ),
            $menu->items(),
        );

        return $this->json(new MenuResponse($items));
    }
}
