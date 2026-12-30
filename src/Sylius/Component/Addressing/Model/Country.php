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

namespace Sylius\Component\Addressing\Model;

class_exists(\Sylius\Addressing\Model\Country::class);

if (false) {
    /** @deprecated since Sylius 2.4, use "\Sylius\Addressing\Model\Country" instead. */
    class Country extends \Sylius\Addressing\Model\Country
    {
    }
}
