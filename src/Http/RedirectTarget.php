<?php

declare(strict_types=1);

namespace ByTIC\Common\Http;

/**
 * The address to go to after a form, from a parameter of the URL. Anyone can write that parameter, so
 * only addresses of this application are accepted. Others would let a link to this site lead to another one.
 */
final class RedirectTarget
{
    /**
     * @param list<string> $hosts the hosts of this application. ".example.com" accepts all its subdomains.
     */
    public static function from(mixed $target, string $default, array $hosts = []): string
    {
        if (!is_string($target) || $target === '' || preg_match('#[\\\\\s\x00-\x1F\x7F]#', $target)) {
            return $default;
        }
        if ($target[0] === '/' && !str_starts_with($target, '//')) {
            return $target;
        }

        $parts = parse_url($target);
        if (!isset($parts['scheme'], $parts['host']) || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return $default;
        }
        $host = strtolower($parts['host']);
        foreach ($hosts as $allowed) {
            $allowed = strtolower($allowed);
            if ($host === ltrim($allowed, '.') || ($allowed !== '' && $allowed[0] === '.' && str_ends_with($host, $allowed))) {
                return $target;
            }
        }

        return $default;
    }

    /**
     * The same with the host of this request, and the subdomains that share its session cookie.
     */
    public static function forCurrentHost(mixed $target, string $default): string
    {
        $cookieDomain = ltrim((string) (session_get_cookie_params()['domain'] ?? ''), '.');

        return self::from($target, $default, array_values(array_filter([
            request()?->getHost(),
            $cookieDomain === '' ? null : '.' . $cookieDomain,
        ])));
    }
}
