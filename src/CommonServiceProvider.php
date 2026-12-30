<?php

declare(strict_types=1);

namespace ByTIC\Common;

use ByTIC\Common\Security\CurrentUserStorage;
use ByTIC\Common\Security\LoginManager;
use Nip\Container\ServiceProviders\Providers\AbstractServiceProvider;
use Nip\Container\ServiceProviders\Providers\BootableServiceProviderInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Security\Csrf\TokenGenerator\UriSafeTokenGenerator;
use Symfony\Component\Security\Csrf\TokenStorage\NativeSessionTokenStorage;

/**
 * The services that the controllers, forms and view functions of this package use.
 *
 * The ids are those of Symfony's SecurityBundle, because Symfony-style controllers look for them.
 */
class CommonServiceProvider extends AbstractServiceProvider implements BootableServiceProviderInterface
{
    public const TOKEN_STORAGE = 'security.token_storage';
    public const CSRF_TOKEN_MANAGER = 'security.csrf.token_manager';

    public function provides(): array
    {
        return [LoginManager::class, self::TOKEN_STORAGE];
    }

    public function register(): void
    {
        $container = $this->getContainer();

        // Used instead of the one of bytic/auth, which does not see a changed role until the next sign in
        $container->share(self::TOKEN_STORAGE, static fn () => new CurrentUserStorage(
            $container->get('auth.token_storage'),
            config('auth.authorization.users', 'users')
        ));
        $container->share(LoginManager::class, static fn () => new LoginManager(
            $container->get(self::TOKEN_STORAGE),
            config('auth.authorization.users', 'users')
        ));
    }

    /**
     * Here and not in register(), so that the one of the application or of FrameworkBundle is kept.
     */
    public function boot(): void
    {
        $container = $this->getContainer();
        if (!$container->has(self::CSRF_TOKEN_MANAGER)) {
            $container->share(self::CSRF_TOKEN_MANAGER, static fn () => new CsrfTokenManager(
                new UriSafeTokenGenerator(),
                new NativeSessionTokenStorage(),
                ''
            ));
        }
    }
}
