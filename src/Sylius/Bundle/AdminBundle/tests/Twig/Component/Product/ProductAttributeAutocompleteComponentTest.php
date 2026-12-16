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

namespace Tests\Sylius\Bundle\AdminBundle\Twig\Component\Product;

use PHPUnit\Framework\TestCase;
use Sylius\Bundle\AdminBundle\Twig\Component\Product\ProductAttributeAutocompleteComponent;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\UX\Autocomplete\Checksum\ChecksumCalculator;

final class ProductAttributeAutocompleteComponentTest extends TestCase
{
    public function testSignsExtraOptionsForTheAutocompleteEndpoint(): void
    {
        $checksumCalculator = new ChecksumCalculator('secret');
        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator
            ->expects($this->once())
            ->method('generate')
            ->with('sylius_admin_entity_autocomplete', ['alias' => 'sylius_admin_product_attribute'])
            ->willReturn('/admin/ajax/autocomplete/sylius_admin_product_attribute')
        ;

        $component = new ProductAttributeAutocompleteComponent($checksumCalculator, $urlGenerator);
        $component->excludedAttributeCodes = ['t_shirt_brand'];

        $this->assertSame(
            [
                'attributeCodes' => ['t_shirt_brand'],
                '@checksum' => $checksumCalculator->calculateForArray(
                    ['attributeCodes' => ['t_shirt_brand']],
                    '/admin/ajax/autocomplete/sylius_admin_product_attribute',
                ),
            ],
            json_decode(base64_decode($component->getExtraOptions(), true), true),
        );
    }
}
