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

namespace Sylius\Currency\Doctrine\ORM;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Currency\Model\CurrencyInterface;
use Sylius\Currency\Repository\CurrencyRepositoryInterface;

/**
 * @implements CurrencyRepositoryInterface<CurrencyInterface>
 */
class CurrencyRepository extends EntityRepository implements CurrencyRepositoryInterface
{
}

if (!class_exists(\Sylius\Bundle\CurrencyBundle\Doctrine\ORM\CurrencyRepository::class, false)) {
    class_alias(CurrencyRepository::class, \Sylius\Bundle\CurrencyBundle\Doctrine\ORM\CurrencyRepository::class);
}
