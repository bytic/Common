<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Security;

use ByTIC\Common\Security\CurrentUserStorage;
use ByTIC\Common\Tests\AbstractTest;
use ByTIC\Common\Tests\Fixtures\Users\MemoryUsers;
use ByTIC\Common\Tests\Fixtures\Users\User;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;

class CurrentUserStorageTest extends AbstractTest
{
    public function testUsesTheRolesOfTheDatabase(): void
    {
        $users = $this->signedInUser(['ROLE_ADMIN']);
        $users->rows[1] = new User(1, ['ROLE_USER']);
        $storage = new CurrentUserStorage(new TokenStorage(), $users);

        self::assertSame(['ROLE_USER'], $storage->getToken()->getRoleNames());
        self::assertSame($users->rows[1], $storage->getToken()->getUser());
        self::assertSame(1, $users->queries);
    }

    public function testDeletedUserIsSignedOut(): void
    {
        $storage = new CurrentUserStorage(new TokenStorage(), $this->signedInUser(['ROLE_ADMIN']));

        self::assertNull($storage->getToken());
        self::assertNull($storage->getToken());
    }

    public function testVisitorHasNoToken(): void
    {
        $users = $this->signedInUser([]);
        $users->rows[1] = $users->current;
        $users->current->authenticated(false);

        self::assertNull((new CurrentUserStorage(new TokenStorage(), $users))->getToken());
    }

    private function signedInUser(array $roles): MemoryUsers
    {
        $users = new MemoryUsers();
        $users->current = new User(1, $roles);
        $users->current->authenticated(true);

        return $users;
    }
}
