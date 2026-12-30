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

namespace Sylius\Addressing\Model;

class ZoneMember implements ZoneMemberInterface
{
    /** @var mixed */
    protected $id;

    /** @var string|null */
    protected $code;

    /** @var ZoneInterface|null */
    protected $belongsTo;

    public function getId()
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): void
    {
        $this->code = $code;
    }

    public function getBelongsTo(): ?ZoneInterface
    {
        return $this->belongsTo;
    }

    public function setBelongsTo(?ZoneInterface $belongsTo): void
    {
        $this->belongsTo = $belongsTo;
    }
}

if (!class_exists(\Sylius\Component\Addressing\Model\ZoneMember::class, false)) {
    class_alias(ZoneMember::class, \Sylius\Component\Addressing\Model\ZoneMember::class);
}
