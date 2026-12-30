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

namespace Sylius\User\Symfony\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class UserLoginType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('_username', TextType::class, [
                'label' => 'sylius.form.user.email',
            ])
            ->add('_password', PasswordType::class, [
                'label' => 'sylius.form.user.password.label',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_user_security_login';
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Form\Type\UserLoginType::class, false)) {
    class_alias(UserLoginType::class, \Sylius\Bundle\UserBundle\Form\Type\UserLoginType::class);
}
