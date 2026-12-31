<?php

declare(strict_types=1);

namespace ByTIC\Common\Security;

use ByTIC\Auth\Models\Users\Resolvers\UsersResolvers;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Signs the users of the application in and out, with the authenticator of bytic/auth.
 */
class LoginManager
{
    /**
     * @param string $users the name of the users manager
     */
    public function __construct(private TokenStorageInterface $tokens, private string $users = 'users')
    {
    }

    public function user(): ?UserInterface
    {
        return $this->tokens->getToken()?->getUser();
    }

    /**
     * Returns null if there is no such user or the password is wrong.
     */
    public function login(string $identifier, string $password): ?UserInterface
    {
        $manager = $this->manager();
        $request = new Request();
        $request->request->set('_username', $manager->getTable() . UsersResolvers::SEPARATOR . $identifier);
        $request->request->set('_password', $password);

        try {
            auth()->authenticateRequest($request);
        } catch (AuthenticationException) {
            return null;
        }

        $user = auth()->currentToken()?->getUser();
        if ($user === null) {
            return null;
        }

        $user->authenticated(true);
        if ($manager->hasField('last_login')) {
            $user->last_login = date('Y-m-d H:i:s');
            $user->update();
        }
        $manager->setAndSaveCurrent($user);
        if (method_exists($manager, 'setCurrentRemembered')) {
            $manager->setCurrentRemembered(false);
        }

        return $user;
    }

    public function logout(): void
    {
        $this->manager()->setAndSaveCurrent(null);
        $this->tokens->setToken(null);

        $request = request();
        if ($request instanceof Request && $request->hasSession()) {
            $request->getSession()->invalidate();
        }
    }

    private function manager(): object
    {
        return ModelLocator::get($this->users);
    }
}
