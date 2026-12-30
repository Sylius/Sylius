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

namespace Sylius\Bundle\CoreBundle\Validator\Constraints;

class_exists(\Sylius\Core\Symfony\Validator\Constraints\ResendOrderConfirmationEmailWithValidOrderStateValidator::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Core\Symfony\Validator\Constraints\ResendOrderConfirmationEmailWithValidOrderStateValidator" instead. */
    final class ResendOrderConfirmationEmailWithValidOrderStateValidator extends \Sylius\Core\Symfony\Validator\Constraints\ResendOrderConfirmationEmailWithValidOrderStateValidator
    {
    }
}
