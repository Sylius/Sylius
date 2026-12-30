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

namespace Sylius\Payment\Model;

use Sylius\Resource\Model\ResourceInterface;
use Sylius\Resource\Model\TranslationInterface;

interface PaymentMethodTranslationInterface extends ResourceInterface, TranslationInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getDescription(): ?string;

    public function setDescription(?string $description): void;

    public function getInstructions(): ?string;

    public function setInstructions(?string $instructions): void;
}

if (!interface_exists(\Sylius\Component\Payment\Model\PaymentMethodTranslationInterface::class, false)) {
    class_alias(PaymentMethodTranslationInterface::class, \Sylius\Component\Payment\Model\PaymentMethodTranslationInterface::class);
}
