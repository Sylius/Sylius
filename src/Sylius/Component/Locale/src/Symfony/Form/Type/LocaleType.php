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

namespace Sylius\Locale\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\FormBuilderInterface;

final class LocaleType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', \Symfony\Component\Form\Extension\Core\Type\LocaleType::class, [
                'label' => 'sylius.form.locale.name',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_locale';
    }
}

if (!class_exists(\Sylius\Bundle\LocaleBundle\Form\Type\LocaleType::class, false)) {
    class_alias(LocaleType::class, \Sylius\Bundle\LocaleBundle\Form\Type\LocaleType::class);
}
