<?php

use Nip\Cache\CacheServiceProvider;
use Nip\Config\Config;
use Nip\Container\Container;
use Symfony\Component\EventDispatcher\EventDispatcher;

define('PROJECT_BASE_PATH', __DIR__ . '/..');
define('TEST_BASE_PATH', __DIR__);
define('TEST_FIXTURE_PATH', __DIR__ . DIRECTORY_SEPARATOR . 'fixtures');

require dirname(__DIR__) . '/vendor/autoload.php';

$container = Container::getInstance() ?? new Container();
Container::setInstance($container);
$container->share('inflector', new Nip\Inflector\Inflector());
$container->share('events', new EventDispatcher());
$container->share('config', new Config([
    'cache' => ['default' => 'array', 'stores' => ['array' => ['driver' => 'array']]],
]));

$cache = new CacheServiceProvider();
$cache->setContainer($container);
$cache->register();
