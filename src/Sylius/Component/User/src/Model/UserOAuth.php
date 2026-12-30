<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\User\Model;

class UserOAuth implements UserOAuthInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $provider;

    /** @var string|null */
    protected $identifier;

    /** @var string|null */
    protected $accessToken;

    /** @var string|null */
    protected $refreshToken;

    /** @var UserInterface|null */
    protected $user;

    public function getId()
    {
        return $this->id;
    }

    public function getProvider(): ?string
    {
        return $this->provider;
    }

    public function setProvider(?string $provider): void
    {
        $this->provider = $provider;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    public function setAccessToken(?string $accessToken): void
    {
        $this->accessToken = $accessToken;
    }

    public function getUser(): ?UserInterface
    {
        return $this->user;
    }

    public function setUser(?UserInterface $user): void
    {
        $this->user = $user;
    }

    public function getRefreshToken(): ?string
    {
        return $this->refreshToken;
    }

    public function setRefreshToken(?string $refreshToken): void
    {
        $this->refreshToken = $refreshToken;
    }
}

if (!class_exists(\Sylius\Component\User\Model\UserOAuth::class, false)) {
    class_alias(UserOAuth::class, \Sylius\Component\User\Model\UserOAuth::class);
}
