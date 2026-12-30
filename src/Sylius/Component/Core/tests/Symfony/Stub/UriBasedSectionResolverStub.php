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

namespace Tests\Sylius\Core\Symfony\Stub;

use Sylius\Bundle\ShopBundle\SectionResolver\ShopSection;
use Sylius\Core\Attribute\AsUriBasedSectionResolver;
use Sylius\Core\SectionResolver\SectionInterface;
use Sylius\Core\SectionResolver\UriBasedSectionResolverInterface;

#[AsUriBasedSectionResolver(priority: 20)]
final class UriBasedSectionResolverStub implements UriBasedSectionResolverInterface
{
    public function getSection(string $uri): SectionInterface
    {
        return new ShopSection();
    }
}
