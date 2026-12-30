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

namespace Sylius\Bundle\TaxonomyBundle\Validator\Constraints;

class_exists(\Sylius\Taxonomy\Symfony\Validator\Constraints\TaxonParentRelationValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Taxonomy\Symfony\Validator\Constraints\TaxonParentRelationValidator" instead. */
    final class TaxonParentRelationValidator extends \Sylius\Taxonomy\Symfony\Validator\Constraints\TaxonParentRelationValidator
    {
    }
}
