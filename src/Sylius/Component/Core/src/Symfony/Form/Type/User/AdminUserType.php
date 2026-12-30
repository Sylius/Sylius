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

namespace Sylius\Core\Symfony\Form\Type\User;

use Sylius\Bundle\UserBundle\Form\Type\UserType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\LocaleType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class AdminUserType extends UserType
{
    public function __construct(string $dataClass, array $validationGroups = [], private ?string $fallbackLocale = null)
    {
        parent::__construct($dataClass, $validationGroups);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('firstName', TextType::class, [
                'required' => false,
                'label' => 'sylius.form.user.first_name',
            ])
            ->add('lastName', TextType::class, [
                'required' => false,
                'label' => 'sylius.form.user.last_name',
            ])
            ->add('localeCode', LocaleType::class, $this->provideLocaleCodeOptions())
            ->add('avatar', AvatarImageType::class, [
                'label' => 'sylius.ui.avatar',
                'required' => false,
            ])
            ->add('administrationAccess', CheckboxType::class, [
                'label' => 'sylius.form.admin_user.administration_access',
                'required' => false,
            ])
            ->add('apiAccess', CheckboxType::class, [
                'label' => 'sylius.form.admin_user.api_access',
                'required' => false,
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_admin_user';
    }

    /** @return array<string, mixed> */
    private function provideLocaleCodeOptions(): array
    {
        $localeCodeOptions = [
            'label' => 'sylius.ui.locale',
            'placeholder' => null,
        ];

        if ($this->fallbackLocale !== null) {
            $localeCodeOptions['preferred_choices'] = [$this->fallbackLocale];
        }

        return $localeCodeOptions;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\User\AdminUserType::class, false)) {
    class_alias(AdminUserType::class, \Sylius\Bundle\CoreBundle\Form\Type\User\AdminUserType::class);
}
