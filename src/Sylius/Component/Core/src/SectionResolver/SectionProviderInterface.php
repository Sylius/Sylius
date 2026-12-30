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

namespace Sylius\Core\SectionResolver;

interface SectionProviderInterface
{
    public function getSection(): ?SectionInterface;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\SectionResolver\SectionProviderInterface::class, false)) {
    class_alias(SectionProviderInterface::class, \Sylius\Bundle\CoreBundle\SectionResolver\SectionProviderInterface::class);
}
