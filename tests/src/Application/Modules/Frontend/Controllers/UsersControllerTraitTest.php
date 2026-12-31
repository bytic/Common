<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Application\Modules\Frontend\Controllers;

use ByTIC\Common\Tests\AbstractTest;
use ByTIC\Common\Tests\Fixtures\Controllers\UsersController;
use Nip\Http\Request;
use Nip\Http\Request\PsrRequest;

class UsersControllerTraitTest extends AbstractTest
{
    public function testRedirectsOnlyToThisSite(): void
    {
        self::assertSame('/profile', $this->target('/profile'));
        self::assertSame('http://www.example.com/profile', $this->target('http://www.example.com/profile'));
        self::assertSame('/', $this->target('https://evil.test/'));
    }

    private function target(string $redirect): string
    {
        $request = Request::create('http://www.example.com/users/login?redirect=' . rawurlencode($redirect));
        app()->share('request', $request);
        $controller = new UsersController();
        $controller->setRequest(new PsrRequest($request));

        return $controller->target('/');
    }
}
