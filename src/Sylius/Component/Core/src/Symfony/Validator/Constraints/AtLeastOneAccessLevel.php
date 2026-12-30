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

namespace Sylius\Core\Symfony\Validator\Constraints;

use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class AtLeastOneAccessLevel extends Constraint
{
    #[HasNamedArguments]
    public function __construct(
        public string $message = 'sylius.admin_user.access_levels.at_least_one',
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct(groups: $groups, payload: $payload);
    }

    public function validatedBy(): string
    {
        return 'sylius_at_least_one_access_level';
    }

    public function getTargets(): string
    {
        return Constraint::CLASS_CONSTRAINT;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Validator\Constraints\AtLeastOneAccessLevel::class, false)) {
    class_alias(AtLeastOneAccessLevel::class, \Sylius\Bundle\CoreBundle\Validator\Constraints\AtLeastOneAccessLevel::class);
}
