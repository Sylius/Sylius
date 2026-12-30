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

namespace Sylius\Core\Symfony\Form\DataTransformer;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Repository\ProductRepositoryInterface;
use Symfony\Component\Form\DataTransformerInterface;
use Webmozart\Assert\Assert;

final class ProductsToCodesTransformer implements DataTransformerInterface
{
    public function __construct(private ProductRepositoryInterface $productRepository)
    {
    }

    /** @throws \InvalidArgumentException */
    public function transform($value): Collection
    {
        Assert::nullOrIsArray($value);

        if (empty($value)) {
            return new ArrayCollection();
        }

        return new ArrayCollection($this->productRepository->findBy(['code' => $value]));
    }

    /**
     * @return array<string>
     *
     * @throws \InvalidArgumentException
     */
    public function reverseTransform($value): array
    {
        Assert::isInstanceOf($value, Collection::class);

        $productCodes = [];

        /** @var ProductInterface $product */
        foreach ($value as $product) {
            $productCodes[] = $product->getCode();
        }

        return $productCodes;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\DataTransformer\ProductsToCodesTransformer::class, false)) {
    class_alias(ProductsToCodesTransformer::class, \Sylius\Bundle\CoreBundle\Form\DataTransformer\ProductsToCodesTransformer::class);
}
