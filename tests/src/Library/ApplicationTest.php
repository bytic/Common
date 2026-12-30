<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Library;

use ByTIC\Common\Library\Application;
use ByTIC\Common\Tests\AbstractTest;

class ApplicationTest extends AbstractTest
{
    public function testAllItsProvidersExist(): void
    {
        $application = new class (TEST_FIXTURE_PATH) extends Application {
        };
        $providers = $application->getGenericProviders();

        self::assertContains(\ByTIC\Auth\AuthServiceProvider::class, $providers);
        self::assertContains(\Nip\DebugBar\DebugBarServiceProvider::class, $providers);
        foreach ($providers as $provider) {
            self::assertTrue(class_exists($provider), $provider);
        }
    }
}
