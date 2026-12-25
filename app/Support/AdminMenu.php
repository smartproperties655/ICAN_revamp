<?php

namespace App\Support;

class AdminMenu
{
    /**
     * CSS class for a sidebar item whose section is being viewed.
     *
     * Replaces the generator package's is_active_menu(), which does not
     * account for the /admin prefix these routes live under.
     *
     * @param  string|array<int, string>  $routes  e.g. '/blogs'
     */
    public static function activeClass(string|array $routes): string
    {
        $path = preg_replace('#^admin/#', '', request()->path());

        foreach ((array) $routes as $route) {
            $route = trim($route, '/');

            if ($route !== '' && ($path === $route || str_starts_with($path, $route . '/'))) {
                return ' active';
            }
        }

        return '';
    }
}
