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

namespace Sylius\Addressing\Twig;

use Sylius\Addressing\Provider\ProvinceNamingProviderInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class ProvinceNamingExtension extends AbstractExtension
{
    public function __construct(private ProvinceNamingProviderInterface $provinceNamingProvider)
    {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('sylius_province_name', [$this->provinceNamingProvider, 'getName']),
            new TwigFilter('sylius_province_abbreviation', [$this->provinceNamingProvider, 'getAbbreviation']),
        ];
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Twig\ProvinceNamingExtension::class, false)) {
    class_alias(ProvinceNamingExtension::class, \Sylius\Bundle\AddressingBundle\Twig\ProvinceNamingExtension::class);
}
