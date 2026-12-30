<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Http;

use ByTIC\Common\Http\RedirectTarget;
use ByTIC\Common\Tests\AbstractTest;
use PHPUnit\Framework\Attributes\DataProvider;

class RedirectTargetTest extends AbstractTest
{
    /**
     * @dataProvider targets
     */
    #[DataProvider('targets')]
    public function testOnlyThisApplication(mixed $target, bool $accepted): void
    {
        $result = RedirectTarget::from($target, '/default', ['www.example.com', '.example.org']);

        self::assertSame($accepted ? $target : '/default', $result);
    }

    public static function targets(): array
    {
        return [
            'path' => ['/blog?page=2#top', true],
            'same host' => ['https://www.example.com/blog', true],
            'host in capitals' => ['https://WWW.example.com/blog', true],
            'subdomain' => ['https://events.example.org/', true],
            'domain of the subdomains' => ['https://example.org/', true],
            'nothing' => [null, false],
            'empty' => ['', false],
            'list' => [['/blog'], false],
            'other host' => ['https://evil.test/', false],
            'other host without scheme' => ['//evil.test/', false],
            'backslash' => ['/\\evil.test/', false],
            'tab' => ["/\t/evil.test/", false],
            'user name that looks like the host' => ['https://www.example.com@evil.test/', false],
            'end that looks like the host' => ['https://evilexample.org/', false],
            'start that looks like the host' => ['https://www.example.com.evil.test/', false],
            'script' => ['javascript:alert(1)', false],
            'script with the host' => ['javascript://www.example.com/%0aalert(1)', false],
            'relative' => ['blog', false],
        ];
    }
}
