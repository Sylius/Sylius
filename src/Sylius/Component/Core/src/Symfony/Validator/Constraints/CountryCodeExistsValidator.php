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

use Sylius\Component\Addressing\Model\CountryInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

final class CountryCodeExistsValidator extends ConstraintValidator
{
    /** @param RepositoryInterface<CountryInterface> $countryRepository */
    public function __construct(private RepositoryInterface $countryRepository)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof CountryCodeExists) {
            throw new UnexpectedTypeException($constraint, CountryCodeExists::class);
        }

        if (empty($value)) {
            return;
        }

        if ($this->countryRepository->findOneBy(['code' => $value]) === null) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ code }}', $value)
                ->addViolation()
            ;
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Validator\Constraints\CountryCodeExistsValidator::class, false)) {
    class_alias(CountryCodeExistsValidator::class, \Sylius\Bundle\CoreBundle\Validator\Constraints\CountryCodeExistsValidator::class);
}
