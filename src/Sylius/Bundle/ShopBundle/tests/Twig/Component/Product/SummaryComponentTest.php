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

namespace Tests\Sylius\Bundle\ShopBundle\Twig\Component\Product;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\ShopBundle\Twig\Component\Product\SummaryComponent;
use Sylius\Component\Core\Model\ProductInterface;
use Sylius\Component\Core\Model\ProductVariantInterface;
use Sylius\Component\Core\Repository\ProductRepositoryInterface;
use Sylius\Component\Core\Repository\ProductVariantRepositoryInterface;
use Sylius\Component\Product\Resolver\ProductVariantResolverInterface;

final class SummaryComponentTest extends TestCase
{
    private MockObject&ProductVariantRepositoryInterface $productVariantRepository;

    private SummaryComponent $summaryComponent;

    private MockObject&ProductVariantInterface $variant;

    protected function setUp(): void
    {
        $this->productVariantRepository = $this->createMock(ProductVariantRepositoryInterface::class);
        $this->variant = $this->createVariant();

        $this->summaryComponent = new SummaryComponent(
            $this->createMock(ProductVariantResolverInterface::class),
            $this->createMock(ProductRepositoryInterface::class),
            $this->productVariantRepository,
        );
        $this->summaryComponent->product = $this->createMock(ProductInterface::class);
        $this->summaryComponent->variant = $this->variant;
    }

    public function testChangesToTheRequestedVariant(): void
    {
        $otherVariant = $this->createVariant();
        $this->productVariantRepository->method('find')->with(2)->willReturn($otherVariant);

        $this->summaryComponent->updateProductVariant(2);

        $this->assertSame($otherVariant, $this->summaryComponent->variant);
    }

    public function testDoesNothingWhenTheVariantDoesNotExist(): void
    {
        $this->productVariantRepository->method('find')->with(4)->willReturn(null);

        $this->summaryComponent->updateProductVariant(4);

        $this->assertSame($this->variant, $this->summaryComponent->variant);
    }

    private function createVariant(): MockObject&ProductVariantInterface
    {
        $variant = $this->createMock(ProductVariantInterface::class);
        $variant->method('isEnabled')->willReturn(true);

        return $variant;
    }
}
