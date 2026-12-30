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

namespace Sylius\Bundle\AddressingBundle\Form\Type;

class_exists(\Sylius\Addressing\Symfony\Form\Type\ProvinceCodeChoiceType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Addressing\Symfony\Form\Type\ProvinceCodeChoiceType" instead. */
    final class ProvinceCodeChoiceType extends \Sylius\Addressing\Symfony\Form\Type\ProvinceCodeChoiceType
    {
    }
}
