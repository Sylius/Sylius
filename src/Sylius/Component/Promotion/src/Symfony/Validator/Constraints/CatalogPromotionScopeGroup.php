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

namespace Sylius\Promotion\Symfony\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class CatalogPromotionScopeGroup extends Constraint
{
    public function validatedBy(): string
    {
        return 'sylius_catalog_promotion_scope_group';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Validator\Constraints\CatalogPromotionScopeGroup::class, false)) {
    class_alias(CatalogPromotionScopeGroup::class, \Sylius\Bundle\PromotionBundle\Validator\Constraints\CatalogPromotionScopeGroup::class);
}
