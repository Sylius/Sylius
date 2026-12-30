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

namespace Sylius\Locale\Model;

use Sylius\Resource\Model\CodeAwareInterface;
use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TimestampableInterface;

interface LocaleInterface extends ResourceInterface, CodeAwareInterface, TimestampableInterface
{
    public function getName(?string $locale = null): ?string;
}

if (!interface_exists(\Sylius\Component\Locale\Model\LocaleInterface::class, false)) {
    class_alias(LocaleInterface::class, \Sylius\Component\Locale\Model\LocaleInterface::class);
}
