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

namespace Sylius\Shipping\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Shipping\Model\ShippingMethodInterface;
use Sylius\Shipping\Repository\ShippingMethodRepositoryInterface;

/**
 * @template T of ShippingMethodInterface
 *
 * @implements ShippingMethodRepositoryInterface<T>
 */
class ShippingMethodRepository extends EntityRepository implements ShippingMethodRepositoryInterface
{
    public function findByName(string $name, string $locale): array
    {
        return $this->createQueryBuilder('o')
            ->innerJoin('o.translations', 'translation')
            ->andWhere('translation.name = :name')
            ->andWhere('translation.locale = :locale')
            ->setParameter('name', $name)
            ->setParameter('locale', $locale)
            ->getQuery()
            ->getResult()
        ;
    }

    public function findEnabledWithRules(): array
    {
        return $this->createQueryBuilder('o')
            ->addSelect('rules')
            ->leftJoin('o.rules', 'rules')
            ->andWhere('o.enabled = :enabled')
            ->setParameter('enabled', true)
            ->getQuery()
            ->getResult()
        ;
    }
}

if (!class_exists(\Sylius\Bundle\ShippingBundle\Doctrine\ORM\ShippingMethodRepository::class, false)) {
    class_alias(ShippingMethodRepository::class, \Sylius\Bundle\ShippingBundle\Doctrine\ORM\ShippingMethodRepository::class);
}
