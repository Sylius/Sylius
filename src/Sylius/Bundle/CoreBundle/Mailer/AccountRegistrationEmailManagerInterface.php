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

namespace Sylius\Bundle\CoreBundle\Mailer;

interface_exists(\Sylius\Core\Mailer\AccountRegistrationEmailManagerInterface::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Mailer\AccountRegistrationEmailManagerInterface" instead. */
    interface AccountRegistrationEmailManagerInterface extends \Sylius\Core\Mailer\AccountRegistrationEmailManagerInterface
    {
    }
}
