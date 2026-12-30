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

namespace Sylius\Core\Symfony\SectionResolver;

use Sylius\Core\SectionResolver\SectionCannotBeResolvedException;
use Sylius\Core\SectionResolver\SectionInterface;
use Sylius\Core\SectionResolver\SectionProviderInterface;
use Sylius\Core\SectionResolver\UriBasedSectionResolverInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Webmozart\Assert\Assert;

final class UriBasedSectionProvider implements SectionProviderInterface
{
    /** @var iterable<UriBasedSectionResolverInterface> */
    private iterable $resolvers;

    /** @param iterable<UriBasedSectionResolverInterface> $resolvers */
    public function __construct(private RequestStack $requestStack, iterable $resolvers)
    {
        Assert::allIsInstanceOf($resolvers, UriBasedSectionResolverInterface::class);
        $this->resolvers = $resolvers;
    }

    public function getSection(): ?SectionInterface
    {
        $request = $this->requestStack->getMainRequest();
        if (null === $request) {
            return null;
        }

        $uri = rawurldecode($request->getPathInfo());

        foreach ($this->resolvers as $resolver) {
            try {
                return $resolver->getSection($uri);
            } catch (SectionCannotBeResolvedException) {
            }
        }

        return null;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\SectionResolver\UriBasedSectionProvider::class, false)) {
    class_alias(UriBasedSectionProvider::class, \Sylius\Bundle\CoreBundle\SectionResolver\UriBasedSectionProvider::class);
}
