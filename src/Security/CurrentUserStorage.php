<?php

declare(strict_types=1);

namespace ByTIC\Common\Security;

use ByTIC\Auth\Security\Authentication\Token\Storage\CurrentUserTokenStorage;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

/**
 * Reads the signed in user again from the database, once per request: the role may have changed since
 * the user signed in, or the account may be gone.
 */
class CurrentUserStorage extends CurrentUserTokenStorage
{
    private bool $refreshed = false;

    protected function currentUserToken(): ?TokenInterface
    {
        if (!$this->refreshed) {
            $this->refreshed = true;
            if (!$this->refreshUser()) {
                $this->setToken(null);

                return null;
            }
        }

        return parent::currentUserToken();
    }

    private function refreshUser(): bool
    {
        $manager = is_string($this->users) ? ModelLocator::get($this->users) : $this->users;
        if (!is_object($manager)) {
            return false;
        }

        $current = $manager->getCurrent();
        if (!is_object($current) || !$current->id || !$current->authenticated()) {
            return false;
        }

        $user = $manager->findOne($current->id);
        if (!is_object($user)) {
            return false;
        }
        $user->authenticated(true);
        $manager->setCurrent($user);

        return true;
    }
}
