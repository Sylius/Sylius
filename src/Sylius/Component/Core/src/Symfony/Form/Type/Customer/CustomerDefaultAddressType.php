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

namespace Sylius\Core\Symfony\Form\Type\Customer;

use Sylius\Core\Symfony\Form\Type\AddressChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CustomerDefaultAddressType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('defaultAddress', AddressChoiceType::class, [
                'customer' => $options['customer'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired('customer');
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_customer_default_address';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\Customer\CustomerDefaultAddressType::class, false)) {
    class_alias(CustomerDefaultAddressType::class, \Sylius\Bundle\CoreBundle\Form\Type\Customer\CustomerDefaultAddressType::class);
}
