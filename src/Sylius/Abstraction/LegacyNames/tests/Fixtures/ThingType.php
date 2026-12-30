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

namespace Tests\Sylius\Abstraction\LegacyNames\Fixtures;

use Symfony\Component\Form\AbstractType;

final class ThingType extends AbstractType
{
    public function __construct(public readonly string $required)
    {
    }
}
