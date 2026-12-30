<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests;

use ByTIC\Common\CommonServiceProvider;
use ByTIC\Common\Security\CurrentUserStorage;
use ByTIC\Common\Security\LoginManager;
use Nip\Container\Container;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class CommonServiceProviderTest extends AbstractTest
{
    public function testAddsTheServices(): void
    {
        $container = $this->boot(new Container());

        self::assertInstanceOf(CurrentUserStorage::class, $container->get('security.token_storage'));
        self::assertInstanceOf(LoginManager::class, $container->get(LoginManager::class));
        self::assertInstanceOf(CsrfTokenManagerInterface::class, $container->get('security.csrf.token_manager'));
    }

    public function testKeepsTheTokenManagerOfTheApplication(): void
    {
        $container = new Container();
        $own = $this->createStub(CsrfTokenManagerInterface::class);
        $container->share('security.csrf.token_manager', $own);

        self::assertSame($own, $this->boot($container)->get('security.csrf.token_manager'));
    }

    private function boot(Container $container): Container
    {
        $container->share('auth.token_storage', new TokenStorage());
        $provider = new CommonServiceProvider();
        $provider->setContainer($container);
        $provider->register();
        $provider->boot();

        return $container;
    }
}
