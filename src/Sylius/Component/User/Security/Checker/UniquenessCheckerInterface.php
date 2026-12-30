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

namespace Sylius\Component\User\Security\Checker;

interface_exists(\Sylius\User\Security\Checker\UniquenessCheckerInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\User\Security\Checker\UniquenessCheckerInterface" instead. */
    interface UniquenessCheckerInterface extends \Sylius\User\Security\Checker\UniquenessCheckerInterface
    {
    }
}
