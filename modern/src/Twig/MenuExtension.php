<?php

namespace App\Twig;

use App\Menu\MenuService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class MenuExtension extends AbstractExtension
{
    public function __construct(private readonly MenuService $menu)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('menu_items', [$this->menu, 'items']),
        ];
    }
}
