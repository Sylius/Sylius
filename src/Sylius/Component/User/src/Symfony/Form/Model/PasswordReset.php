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

namespace Sylius\User\Symfony\Form\Model;

class PasswordReset
{
    private ?string $password = null;

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Form\Model\PasswordReset::class, false)) {
    class_alias(PasswordReset::class, \Sylius\Bundle\UserBundle\Form\Model\PasswordReset::class);
}
