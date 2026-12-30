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

namespace Sylius\Addressing\Symfony\Validator\Constraints;

use Sylius\Addressing\Model\AddressInterface;
use Sylius\Addressing\Model\CountryInterface;
use Sylius\Addressing\Model\ProvinceInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Webmozart\Assert\Assert;

class ProvinceAddressConstraintValidator extends ConstraintValidator
{
    /**
     * @param RepositoryInterface<CountryInterface> $countryRepository
     * @param RepositoryInterface<ProvinceInterface> $provinceRepository
     */
    public function __construct(private RepositoryInterface $countryRepository, private RepositoryInterface $provinceRepository)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$value instanceof AddressInterface) {
            throw new \InvalidArgumentException(
                'ProvinceAddressConstraintValidator can only validate instances of "Sylius\Addressing\Model\AddressInterface"',
            );
        }

        /** @var ProvinceAddressConstraint $constraint */
        Assert::isInstanceOf($constraint, ProvinceAddressConstraint::class);

        $propertyPath = $this->context->getPropertyPath();

        foreach (iterator_to_array($this->context->getViolations()) as $violation) {
            if (str_starts_with($violation->getPropertyPath(), $propertyPath)) {
                return;
            }
        }

        if (!$this->isProvinceValid($value)) {
            $this->context
                ->buildViolation($constraint->message)
                ->atPath('provinceCode')
                ->addViolation()
            ;
        }
    }

    protected function isProvinceValid(AddressInterface $address): bool
    {
        $countryCode = $address->getCountryCode();

        /** @var CountryInterface|null $country */
        $country = $this->countryRepository->findOneBy(['code' => $countryCode]);

        if (null === $country) {
            return true;
        }

        if (!$country->hasProvinces() && null !== $address->getProvinceCode()) {
            return false;
        }

        if (!$country->hasProvinces()) {
            return true;
        }

        if (null === $address->getProvinceCode()) {
            return false;
        }

        /** @var ProvinceInterface|null $province */
        $province = $this->provinceRepository->findOneBy(['code' => $address->getProvinceCode()]);

        if (null === $province) {
            return false;
        }

        return $country->hasProvince($province);
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Validator\Constraints\ProvinceAddressConstraintValidator::class, false)) {
    class_alias(ProvinceAddressConstraintValidator::class, \Sylius\Bundle\AddressingBundle\Validator\Constraints\ProvinceAddressConstraintValidator::class);
}
