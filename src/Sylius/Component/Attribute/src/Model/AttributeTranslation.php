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

namespace Sylius\Attribute\Model;

use Sylius\Resource\Model\AbstractTranslation;

class AttributeTranslation extends AbstractTranslation implements AttributeTranslationInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $name;

    public function getId()
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}

if (!class_exists(\Sylius\Component\Attribute\Model\AttributeTranslation::class, false)) {
    class_alias(AttributeTranslation::class, \Sylius\Component\Attribute\Model\AttributeTranslation::class);
}
