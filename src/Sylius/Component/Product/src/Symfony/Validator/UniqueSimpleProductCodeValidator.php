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

namespace Sylius\Product\Symfony\Validator;

use Sylius\Product\Model\ProductInterface;
use Sylius\Product\Model\ProductVariantInterface;
use Sylius\Product\Repository\ProductVariantRepositoryInterface;
use Sylius\Product\Symfony\Validator\Constraint\UniqueSimpleProductCode;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Webmozart\Assert\Assert;

final class UniqueSimpleProductCodeValidator extends ConstraintValidator
{
    public function __construct(private ProductVariantRepositoryInterface $productVariantRepository)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        /** @var UniqueSimpleProductCode $constraint */
        Assert::isInstanceOf($constraint, UniqueSimpleProductCode::class);

        if (!$value instanceof ProductInterface) {
            throw new UnexpectedTypeException($value, ProductInterface::class);
        }

        if (!$value->isSimple()) {
            return;
        }

        /** @var ProductVariantInterface|null $existingProductVariant */
        $existingProductVariant = $this->productVariantRepository->findOneBy(['code' => $value->getCode()]);

        if (null !== $existingProductVariant && $existingProductVariant->getProduct()->getId() !== $value->getId()) {
            $this->context->buildViolation($constraint->message)
                ->atPath('code')
                ->addViolation()
            ;
        }
    }
}

if (!class_exists(\Sylius\Bundle\ProductBundle\Validator\UniqueSimpleProductCodeValidator::class, false)) {
    class_alias(UniqueSimpleProductCodeValidator::class, \Sylius\Bundle\ProductBundle\Validator\UniqueSimpleProductCodeValidator::class);
}
