<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Fixtures\Controllers;

use ByTIC\Common\Application\Modules\Frontend\Controllers\Traits\UsersControllerTrait;
use Nip\Controllers\Controller;
use Nip\Controllers\Traits\HasViewTrait;

class UsersController extends Controller
{
    use HasViewTrait;
    use UsersControllerTrait;

    public function target(string $default): string
    {
        return $this->getRedirectTarget($default);
    }

    protected function _getUser()
    {
        return null;
    }
}
