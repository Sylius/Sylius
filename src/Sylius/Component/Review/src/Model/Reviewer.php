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

namespace Sylius\Review\Model;

class Reviewer implements ReviewerInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $email;

    /** @var string|null */
    protected $firstName;

    /** @var string|null */
    protected $lastName;

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }
}

if (!class_exists(\Sylius\Component\Review\Model\Reviewer::class, false)) {
    class_alias(Reviewer::class, \Sylius\Component\Review\Model\Reviewer::class);
}
