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

namespace Sylius\Core\Mailer;

use Sylius\Core\Model\ChannelInterface;

interface ContactEmailManagerInterface
{
    /**
     * @param array<array-key, mixed> $data
     * @param array<string> $recipients
     */
    public function sendContactRequest(
        array $data,
        array $recipients,
        ChannelInterface $channel,
        string $localeCode,
    ): void;
}

if (!interface_exists(\Sylius\Bundle\CoreBundle\Mailer\ContactEmailManagerInterface::class, false)) {
    class_alias(ContactEmailManagerInterface::class, \Sylius\Bundle\CoreBundle\Mailer\ContactEmailManagerInterface::class);
}
