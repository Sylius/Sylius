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

namespace Sylius\Attribute\Repository;

use Sylius\Attribute\Model\AttributeTranslationInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

/**
 * @template T of AttributeTranslationInterface
 *
 * @extends RepositoryInterface<T>
 */
interface AttributeTranslationRepositoryInterface extends RepositoryInterface
{
}

if (!interface_exists(\Sylius\Component\Attribute\Repository\AttributeTranslationRepositoryInterface::class, false)) {
    class_alias(AttributeTranslationRepositoryInterface::class, \Sylius\Component\Attribute\Repository\AttributeTranslationRepositoryInterface::class);
}
