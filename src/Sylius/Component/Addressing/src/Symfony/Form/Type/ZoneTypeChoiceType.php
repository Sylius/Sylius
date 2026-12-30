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

namespace Sylius\Addressing\Symfony\Form\Type;

use Sylius\Addressing\Model\ZoneInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ZoneTypeChoiceType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'choices' => [
                    'sylius.form.zone.types.country' => ZoneInterface::TYPE_COUNTRY,
                    'sylius.form.zone.types.province' => ZoneInterface::TYPE_PROVINCE,
                    'sylius.form.zone.types.zone' => ZoneInterface::TYPE_ZONE,
                ],
                'label' => 'sylius.form.zone.type',
            ])
        ;
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_zone_type_choice';
    }
}

if (!class_exists(\Sylius\Bundle\AddressingBundle\Form\Type\ZoneTypeChoiceType::class, false)) {
    class_alias(ZoneTypeChoiceType::class, \Sylius\Bundle\AddressingBundle\Form\Type\ZoneTypeChoiceType::class);
}
