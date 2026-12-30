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

namespace Sylius\Bundle\ReviewBundle\Form\Type;

class_exists(\Sylius\Review\Symfony\Form\Type\ReviewType::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Review\Symfony\Form\Type\ReviewType" instead. */
    abstract class ReviewType extends \Sylius\Review\Symfony\Form\Type\ReviewType
    {
    }
}
