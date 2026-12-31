<?php

namespace ByTIC\Common\Library;

use Nip\Framework\Application as FrameworkApplication;

/**
 * The application of bytic/framework with the providers of config/app.php of this package.
 */
abstract class Application extends FrameworkApplication
{
    /**
     * Used when the configuration has no app.providers.
     *
     * @return array
     */
    public function getGenericProviders()
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';

        return $config['providers'];
    }
}
