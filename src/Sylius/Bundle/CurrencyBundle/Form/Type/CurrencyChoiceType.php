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

namespace Sylius\Bundle\CurrencyBundle\Form\Type;

class_exists(\Sylius\Currency\Symfony\Form\Type\CurrencyChoiceType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Currency\Symfony\Form\Type\CurrencyChoiceType" instead. */
    final class CurrencyChoiceType extends \Sylius\Currency\Symfony\Form\Type\CurrencyChoiceType
    {
    }
}
