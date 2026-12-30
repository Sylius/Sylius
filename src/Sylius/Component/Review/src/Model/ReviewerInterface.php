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

use Sylius\Resource\Model\ResourceInterface;

interface ReviewerInterface extends ResourceInterface
{
    public function getEmail(): ?string;

    public function setEmail(?string $email): void;

    public function getFirstName(): ?string;

    public function setFirstName(?string $firstName): void;

    public function getLastName(): ?string;

    public function setLastName(?string $lastName): void;
}

if (!interface_exists(\Sylius\Component\Review\Model\ReviewerInterface::class, false)) {
    class_alias(ReviewerInterface::class, \Sylius\Component\Review\Model\ReviewerInterface::class);
}
