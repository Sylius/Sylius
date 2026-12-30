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

namespace Sylius\Product\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Product\Model\ProductTranslationInterface;
use Sylius\Product\Repository\ProductTranslationRepositoryInterface;

/**
 * @template T of ProductTranslationInterface
 *
 * @implements ProductTranslationRepositoryInterface<T>
 */
class ProductTranslationRepository extends EntityRepository implements ProductTranslationRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductTranslationRepository::class, false)) {
    class_alias(ProductTranslationRepository::class, \Sylius\Bundle\ProductBundle\Doctrine\ORM\ProductTranslationRepository::class);
}
