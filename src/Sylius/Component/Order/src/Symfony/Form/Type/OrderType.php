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

namespace Sylius\Order\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;

final class OrderType extends AbstractResourceType
{
    public function getBlockPrefix(): string
    {
        return 'sylius_order';
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\Form\Type\OrderType::class, false)) {
    class_alias(OrderType::class, \Sylius\Bundle\OrderBundle\Form\Type\OrderType::class);
}
