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

namespace Sylius\Bundle\ProductBundle\Form\EventSubscriber;

class_exists(\Sylius\Product\Symfony\Form\EventSubscriber\GenerateProductVariantsSubscriber::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Product\Symfony\Form\EventSubscriber\GenerateProductVariantsSubscriber" instead. */
    final readonly class GenerateProductVariantsSubscriber extends \Sylius\Product\Symfony\Form\EventSubscriber\GenerateProductVariantsSubscriber
    {
    }
}
