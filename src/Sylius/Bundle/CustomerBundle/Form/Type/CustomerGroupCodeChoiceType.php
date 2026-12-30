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

namespace Sylius\Bundle\CustomerBundle\Form\Type;

class_exists(\Sylius\Customer\Symfony\Form\Type\CustomerGroupCodeChoiceType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Customer\Symfony\Form\Type\CustomerGroupCodeChoiceType" instead. */
    final class CustomerGroupCodeChoiceType extends \Sylius\Customer\Symfony\Form\Type\CustomerGroupCodeChoiceType
    {
    }
}
