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

namespace Sylius\Promotion\Symfony\Form\Type;

use Sylius\Promotion\Symfony\Form\Type\Core\AbstractConfigurationCollectionType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PromotionActionCollectionType extends AbstractConfigurationCollectionType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        parent::configureOptions($resolver);

        $resolver->setDefault('entry_type', PromotionActionType::class);
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_promotion_action_collection';
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\PromotionActionCollectionType::class, false)) {
    class_alias(PromotionActionCollectionType::class, \Sylius\Bundle\PromotionBundle\Form\Type\PromotionActionCollectionType::class);
}
