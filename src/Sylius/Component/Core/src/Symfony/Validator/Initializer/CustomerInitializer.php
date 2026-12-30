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

namespace Sylius\Core\Symfony\Validator\Initializer;

use Sylius\Component\User\Canonicalizer\CanonicalizerInterface;
use Sylius\Core\Model\CustomerInterface;
use Symfony\Component\Validator\ObjectInitializerInterface;

final class CustomerInitializer implements ObjectInitializerInterface
{
    public function __construct(private CanonicalizerInterface $canonicalizer)
    {
    }

    public function initialize(mixed $object): void
    {
        if ($object instanceof CustomerInterface) {
            $emailCanonical = $this->canonicalizer->canonicalize($object->getEmail());
            $object->setEmailCanonical($emailCanonical);
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Validator\Initializer\CustomerInitializer::class, false)) {
    class_alias(CustomerInitializer::class, \Sylius\Bundle\CoreBundle\Validator\Initializer\CustomerInitializer::class);
}
