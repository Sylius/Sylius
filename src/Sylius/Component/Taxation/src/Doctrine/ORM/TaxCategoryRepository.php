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

namespace Sylius\Taxation\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Taxation\Model\TaxCategoryInterface;
use Sylius\Taxation\Repository\TaxCategoryRepositoryInterface;

/**
 * @template T of TaxCategoryInterface
 *
 * @implements TaxCategoryRepositoryInterface<T>
 */
class TaxCategoryRepository extends EntityRepository implements TaxCategoryRepositoryInterface
{
    public function findByName(string $name): array
    {
        return $this->findBy(['name' => $name]);
    }
}

if (!class_exists(\Sylius\Bundle\TaxationBundle\Doctrine\ORM\TaxCategoryRepository::class, false)) {
    class_alias(TaxCategoryRepository::class, \Sylius\Bundle\TaxationBundle\Doctrine\ORM\TaxCategoryRepository::class);
}
