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

class PasswordResetRequest
{
    private ?string $email = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Form\Model\PasswordResetRequest::class, false)) {
    class_alias(PasswordResetRequest::class, \Sylius\Bundle\UserBundle\Form\Model\PasswordResetRequest::class);
}
