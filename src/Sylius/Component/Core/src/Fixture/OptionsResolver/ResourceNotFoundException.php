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

namespace Sylius\Core\Fixture\OptionsResolver;

final class ResourceNotFoundException extends \RuntimeException
{
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Fixture\OptionsResolver\ResourceNotFoundException::class, false)) {
    class_alias(ResourceNotFoundException::class, \Sylius\Bundle\CoreBundle\Fixture\OptionsResolver\ResourceNotFoundException::class);
}
