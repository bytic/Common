<?php

declare(strict_types=1);

namespace ByTIC\Common\View;

use ByTIC\Common\CommonServiceProvider;
use Nip\View\View;

/**
 * Functions for the templates: $this->url(), $this->csrf() and $this->currentUser().
 */
final class ViewFunctions
{
    public static function register(View $view): void
    {
        $functions = [
            // The URL of a route, as path() in Twig
            'url' => static fn (string $route, array $params = []): string => app('router')->generate($route, $params),
            // The hidden field that isCsrfTokenValid() of a controller checks
            'csrf' => static fn (string $id, string $field = '_token'): string => sprintf(
                '<input type="hidden" name="%s" value="%s">',
                htmlspecialchars($field),
                htmlspecialchars(app(CommonServiceProvider::CSRF_TOKEN_MANAGER)->getToken($id)->getValue())
            ),
            'currentUser' => static fn () => app(CommonServiceProvider::TOKEN_STORAGE)->getToken()?->getUser(),
        ];

        foreach ($functions as $name => $function) {
            if (!$view->doesFunctionExist($name)) {
                $view->addMethods([$name => $function]);
            }
        }
    }
}
