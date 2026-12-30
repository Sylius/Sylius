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

namespace Sylius\Bundle\OrderBundle\Twig;

class_exists(\Sylius\Order\Twig\AggregateAdjustmentsExtension::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Order\Twig\AggregateAdjustmentsExtension" instead. */
    final class AggregateAdjustmentsExtension extends \Sylius\Order\Twig\AggregateAdjustmentsExtension
    {
    }
}
