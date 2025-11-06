<?php

namespace App\Security;

use Symfony\Component\Security\Core\User\UserInterface;

class FakeUser implements UserInterface
{
    public function getUserIdentifier(): string
    {
        return 'testuser'; // this appears as the logged-in username
    }

    public function getRoles(): array
    {
        return ['ROLE_USER']; // protected route access
    }

    public function eraseCredentials(): void
    {
        // nothing to erase because no password is stored
    }

    public function getPassword(): ?string
    {
        return null; // no password used
    }
}
