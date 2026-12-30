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

use Sylius\Core\Symfony\Form\Type\ImageType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;

final class AvatarImageType extends ImageType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->remove('type')
            ->add('file', FileType::class, [
                'label' => 'sylius.form.image.file',
            ])
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_avatar_image';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Form\Type\User\AvatarImageType::class, false)) {
    class_alias(AvatarImageType::class, \Sylius\Bundle\CoreBundle\Form\Type\User\AvatarImageType::class);
}
