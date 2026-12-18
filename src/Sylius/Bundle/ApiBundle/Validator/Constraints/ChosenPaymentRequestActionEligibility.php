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

namespace Sylius\Bundle\ApiBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/** @experimental  */
#[\Attribute]
final class ChosenPaymentRequestActionEligibility extends Constraint
{
    public string $notAvailable = 'sylius.payment_request.action_not_available';

    public string $notExist = 'sylius.payment_method.not_exist';

    public string $notAllowed = 'sylius.payment_request.action_not_allowed';

    public string $invalidPaymentState = 'sylius.payment_request.invalid_payment_state';

    public function validatedBy(): string
    {
        return 'sylius_api_chosen_payment_request_action_eligibility';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
