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

namespace Sylius\Bundle\LocaleBundle\Form\DataTransformer;

class_exists(\Sylius\Locale\Symfony\Form\DataTransformer\LocaleToCodeTransformer::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Locale\Symfony\Form\DataTransformer\LocaleToCodeTransformer" instead. */
    final class LocaleToCodeTransformer extends \Sylius\Locale\Symfony\Form\DataTransformer\LocaleToCodeTransformer
    {
    }
}
