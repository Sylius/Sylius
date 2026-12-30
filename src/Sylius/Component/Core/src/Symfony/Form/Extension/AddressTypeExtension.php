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

namespace Sylius\Core\Symfony\Form\Extension;

use Sylius\Bundle\AddressingBundle\Form\Type\AddressType;
use Sylius\Core\Model\ChannelInterface;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AddressTypeExtension extends AbstractTypeExtension
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefault('channel', null)
            ->setAllowedTypes('channel', ['null', ChannelInterface::class])
        ;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var ChannelInterface|null $channel */
        $channel = $options['channel'];

        if ($channel === null || $channel->getEnabledCountries()->count() === 0) {
            return;
        }

        $oldCountryCodeField = $builder->get('countryCode');

        $countryCodeField = $builder->create(
            $oldCountryCodeField->getName(),
            $oldCountryCodeField->getType()->getInnerType()::class,
            array_replace($oldCountryCodeField->getOptions(), ['choices' => $channel->getEnabledCountries()->toArray()]),
        );

        $builder->add($countryCodeField);
    }

    public static function getExtendedTypes(): array
    {
        return [AddressType::class];
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Extension\AddressTypeExtension::class, false)) {
    class_alias(AddressTypeExtension::class, \Sylius\Bundle\CoreBundle\Form\Extension\AddressTypeExtension::class);
}
