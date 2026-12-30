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

namespace Sylius\Core\Command\Account;

readonly class ResendVerificationEmail
{
    public function __construct(
        public string $channelCode,
        public string $localeCode,
        public string $email,
        public bool $sendVerificationLink = false,
    ) {
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Command\Account\ResendVerificationEmail::class, false)) {
    class_alias(ResendVerificationEmail::class, \Sylius\Bundle\CoreBundle\Command\Account\ResendVerificationEmail::class);
}
