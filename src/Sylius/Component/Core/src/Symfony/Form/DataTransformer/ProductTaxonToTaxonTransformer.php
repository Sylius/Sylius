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

use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Model\ProductTaxonInterface;
use Sylius\Core\Model\TaxonInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class ProductTaxonToTaxonTransformer implements DataTransformerInterface
{
    /**
     * @param FactoryInterface<ProductTaxonInterface> $productTaxonFactory
     * @param RepositoryInterface<ProductTaxonInterface> $productTaxonRepository
     */
    public function __construct(
        private FactoryInterface $productTaxonFactory,
        private RepositoryInterface $productTaxonRepository,
        private ProductInterface $product,
    ) {
    }

    public function transform(mixed $value): ?TaxonInterface
    {
        if (null === $value) {
            return null;
        }

        $this->assertTransformationValueType($value, ProductTaxonInterface::class);

        return $value->getTaxon();
    }

    public function reverseTransform(mixed $value): ?ProductTaxonInterface
    {
        if (null === $value) {
            return null;
        }

        $this->assertTransformationValueType($value, TaxonInterface::class);

        /** @var ProductTaxonInterface|null $productTaxon */
        $productTaxon = $this->productTaxonRepository->findOneBy(['taxon' => $value, 'product' => $this->product]);

        if (null === $productTaxon) {
            /** @var ProductTaxonInterface $productTaxon */
            $productTaxon = $this->productTaxonFactory->createNew();
            $productTaxon->setProduct($this->product);
            $productTaxon->setTaxon($value);
        }

        return $productTaxon;
    }

    /**
     * @throws TransformationFailedException
     */
    private function assertTransformationValueType(mixed $value, string $expectedType): void
    {
        if (!($value instanceof $expectedType)) {
            throw new TransformationFailedException(
                sprintf(
                    'Expected "%s", but got "%s"',
                    $expectedType,
                    get_debug_type($value),
                ),
            );
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\DataTransformer\ProductTaxonToTaxonTransformer::class, false)) {
    class_alias(ProductTaxonToTaxonTransformer::class, \Sylius\Bundle\CoreBundle\Form\DataTransformer\ProductTaxonToTaxonTransformer::class);
}
