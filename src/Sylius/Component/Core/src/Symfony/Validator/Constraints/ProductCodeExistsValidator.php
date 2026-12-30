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

namespace Sylius\Core\Symfony\Validator\Constraints;

use Sylius\Core\Model\ProductInterface;
use Sylius\Core\Repository\ProductRepositoryInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class ProductCodeExistsValidator extends ConstraintValidator
{
    /** @param ProductRepositoryInterface<ProductInterface> $productRepository */
    public function __construct(private ProductRepositoryInterface $productRepository)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ProductCodeExists) {
            throw new UnexpectedTypeException($constraint, ProductCodeExists::class);
        }

        if (empty($value)) {
            return;
        }

        if ($this->productRepository->findOneByCode($value) === null) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ code }}', $value)
                ->addViolation()
            ;
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Validator\Constraints\ProductCodeExistsValidator::class, false)) {
    class_alias(ProductCodeExistsValidator::class, \Sylius\Bundle\CoreBundle\Validator\Constraints\ProductCodeExistsValidator::class);
}
