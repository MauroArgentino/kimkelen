<?php

namespace App\Menu;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Yaml\Yaml;

/**
 * Lee el menu.yml del legacy y deja pasar solo las entradas que ya tienen
 * equivalentes en la app moderna. Las credenciales sfGuard se mapean a roles
 * mínimos hasta que se importen los permisos finos.
 */
final class MenuService
{
    private const HELP_URL = 'https://github.com/Desarrollo-CeSPI/kimkelen';

    /** URLs del legacy que ya tienen pantalla portada. */
    private const URL_MAP = [
        'mainBackend/index' => '/',
        'student/index' => '/student',
        'schoolyear/index' => '/school-years',
        'career/index' => '/careers',
        'subject/index' => '/subjects',
        'sfGuardUser/index' => '/users',
        'classroom/index' => '/classrooms',
        '@classroom' => '/classrooms',
    ];

    private ?array $items = null;

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
        #[Autowire('%env(bool:SPA_ENABLED)%')]
        private readonly bool $spaEnabled,
        private readonly Security $security,
    ) {
    }

    /** @return array<int, MenuItem> */
    public function items(): array
    {
        if (null !== $this->items) {
            return $this->items;
        }

        $path = dirname($this->projectDir) . '/apps/backend/config/menu.yml';
        if (!is_file($path)) {
            return $this->items = $this->modernItems();
        }

        $legacy = Yaml::parse($this->sanitize(file_get_contents($path)));
        $items = [];

        // En el legacy, `root` guarda las secciones como claves directas.
        foreach ((array) ($legacy['root'] ?? []) as $key => $node) {
            if (!in_array($key, ['credentials', 'menu'], true) && is_array($node)) {
                $this->walk($node, '', $items);
            }
        }

        return $this->items = array_merge($items, $this->modernItems());
    }

    /**
     * El menu.yml legacy usa @rutas sin comillas y una expresión PHP para el
     * helpdesk. Los normalizamos antes de pasarlos al parser YAML de Symfony.
     */
    private function sanitize(string $yaml): string
    {
        $yaml = preg_replace(
            "/^(\s*url:\s*)'<\?php.*\?>'\s*$/m",
            "$1'legacy_helpdesk_url'",
            $yaml,
        ) ?? $yaml;

        return preg_replace(
            "/^(\s*url:\s*)(@[^\s]+)\s*$/m",
            "$1'$2'",
            $yaml,
        ) ?? $yaml;
    }

    /** @param array<int, MenuItem> $items */
    private function walk(array $node, string $section, array &$items): void
    {
        $credentials = $node['credentials'] ?? [];
        if (is_array($credentials) && !$this->isAllowed($credentials)) {
            return;
        }

        $title = trim((string) ($node['title'] ?? ''));
        $nextSection = '' === $title
            ? $section
            : ('' === $section ? $title : $section . ' / ' . $title);

        $url = isset($node['url'])
            ? $this->resolveUrl(trim((string) $node['url']))
            : null;

        if (null !== $url && '' !== $title) {
            $items[] = new MenuItem(
                $title,
                $url,
                '' === $section ? null : $section,
                isset($node['target']) ? (string) $node['target'] : null,
            );
        }

        foreach ((array) ($node['menu'] ?? []) as $child) {
            if (is_array($child)) {
                $this->walk($child, $nextSection, $items);
            }
        }
    }

    private function resolveUrl(string $legacyUrl): ?string
    {
        if ('legacy_helpdesk_url' === $legacyUrl || '@manual_administracion' === $legacyUrl) {
            return self::HELP_URL;
        }

        return self::URL_MAP[$legacyUrl] ?? null;
    }

    /** @param array<mixed> $credentials */
    private function isAllowed(array $credentials): bool
    {
        if ([] === $credentials) {
            return true;
        }

        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }

        $flat = [];
        array_walk_recursive($credentials, static function ($value) use (&$flat): void {
            $flat[] = (string) $value;
        });

        foreach ($flat as $credential) {
            if (!str_starts_with($credential, 'show_')) {
                return false;
            }
        }

        return $this->security->isGranted('ROLE_USER');
    }

    /** @return array<int, MenuItem> */
    private function modernItems(): array
    {
        $items = [
            new MenuItem('Flavors', '/flavors', 'Kimkëlen moderno'),
            new MenuItem('Analítico demo', '/student/1/analytical', 'Kimkëlen moderno'),
            new MenuItem('API JSON', '/api-docs', 'Kimkëlen moderno'),
        ];

        if ($this->spaEnabled) {
            $items[] = new MenuItem('Interfaz moderna', '/app', 'Kimkëlen moderno');
        }

        return $items;
    }
}
