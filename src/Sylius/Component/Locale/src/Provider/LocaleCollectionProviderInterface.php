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

namespace Sylius\Locale\Provider;

use Sylius\Locale\Model\LocaleInterface;

interface LocaleCollectionProviderInterface
{
    /**
     * @return array<array-key, LocaleInterface>
     */
    public function getAll(): array;
}

if (!interface_exists(\Sylius\Component\Locale\Provider\LocaleCollectionProviderInterface::class, false)) {
    class_alias(LocaleCollectionProviderInterface::class, \Sylius\Component\Locale\Provider\LocaleCollectionProviderInterface::class);
}
