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

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;

final class UserRequestPasswordResetType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'sylius.form.user.email',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_user_request_password_reset';
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Form\Type\UserRequestPasswordResetType::class, false)) {
    class_alias(UserRequestPasswordResetType::class, \Sylius\Bundle\UserBundle\Form\Type\UserRequestPasswordResetType::class);
}
