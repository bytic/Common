<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Fixtures\Users;

use Symfony\Component\Security\Core\User\UserInterface;

class User implements UserInterface
{
    private bool $authenticated = false;

    public function __construct(public int $id, private array $roles = ['ROLE_USER'])
    {
    }

    public function authenticated(?bool $value = null): bool
    {
        return $this->authenticated = $value ?? $this->authenticated;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getUserIdentifier(): string
    {
        return 'user' . $this->id;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
    }
}
