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

namespace Sylius\Product\Symfony\Form\DataTransformer;

use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductOptionValueInterface;
use Sylius\Product\Model\ProductVariantInterface;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Symfony\Component\Form\Exception\UnexpectedTypeException;

final class ProductVariantToProductOptionsTransformer implements DataTransformerInterface
{
    public function __construct(private ProductInterface $product)
    {
    }

    /**
     * @return array<ProductOptionValueInterface>
     *
     * @throws UnexpectedTypeException
     */
    public function transform($value): array
    {
        if (null === $value) {
            return [];
        }

        if (!$value instanceof ProductVariantInterface) {
            throw new UnexpectedTypeException($value, ProductVariantInterface::class);
        }

        return array_combine(
            array_map(
                fn (ProductOptionValueInterface $productOptionValue): string => (string) $productOptionValue->getOptionCode(),
                $value->getOptionValues()->toArray(),
            ),
            $value->getOptionValues()->toArray(),
        );
    }

    public function reverseTransform($value): ?ProductVariantInterface
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!is_array($value) && !$value instanceof \Traversable && !$value instanceof \ArrayAccess) {
            throw new UnexpectedTypeException($value, '\Traversable or \ArrayAccess');
        }

        return $this->matches(is_array($value) ? $value : iterator_to_array($value));
    }

    /**
     * @param array<ProductOptionValueInterface> $optionValues
     *
     * @throws TransformationFailedException
     */
    private function matches(array $optionValues): ProductVariantInterface
    {
        foreach ($this->product->getVariants() as $variant) {
            foreach ($optionValues as $optionValue) {
                if (null === $optionValue || !$variant->hasOptionValue($optionValue)) {
                    continue 2;
                }
            }

            return $variant;
        }

        throw new TransformationFailedException(sprintf(
            'Variant "%s" not found for product %s',
            !empty($optionValues[0]) ? $optionValues[0]->getCode() : '',
            $this->product->getCode(),
        ));
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Form\DataTransformer\ProductVariantToProductOptionsTransformer::class, false)) {
    class_alias(ProductVariantToProductOptionsTransformer::class, \Sylius\Bundle\ProductBundle\Form\DataTransformer\ProductVariantToProductOptionsTransformer::class);
}
