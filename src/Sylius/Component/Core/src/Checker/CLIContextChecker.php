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

namespace Sylius\Core\Checker;

use Symfony\Component\HttpFoundation\RequestStack;

final class CLIContextChecker implements CLIContextCheckerInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    public function isExecutedFromCLI(): bool
    {
        return null === $this->requestStack->getCurrentRequest();
    }
}

if (!class_exists(\Sylius\Component\Core\Checker\CLIContextChecker::class, false)) {
    class_alias(CLIContextChecker::class, \Sylius\Component\Core\Checker\CLIContextChecker::class);
}
