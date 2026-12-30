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

namespace Sylius\User\Symfony\Form;

use Symfony\Component\Form\DataTransformerInterface;

final class UserVerifiedAtToBooleanTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): mixed
    {
        return (bool) $value;
    }

    public function reverseTransform(mixed $value): mixed
    {
        return $value ? new \DateTime() : null;
    }
}

if (!class_exists(\Sylius\Bundle\UserBundle\Form\UserVerifiedAtToBooleanTransformer::class, false)) {
    class_alias(UserVerifiedAtToBooleanTransformer::class, \Sylius\Bundle\UserBundle\Form\UserVerifiedAtToBooleanTransformer::class);
}
