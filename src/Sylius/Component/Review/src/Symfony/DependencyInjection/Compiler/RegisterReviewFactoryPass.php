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

namespace Sylius\Review\Symfony\DependencyInjection\Compiler;

use Sylius\Review\Factory\ReviewFactory;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

final class RegisterReviewFactoryPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        foreach ($container->getParameter('sylius.review.subjects') as $subject => $configuration) {
            $factory = $container->findDefinition('sylius.factory.' . $subject . '_review');

            $reviewFactoryDefinition = new Definition(ReviewFactory::class, [$factory]);
            $reviewFactoryDefinition->setPublic(true);

            $container->setDefinition(sprintf('sylius.factory.%s_review', $subject), $reviewFactoryDefinition);
        }
    }
}

if (!class_exists(\Sylius\Bundle\ReviewBundle\DependencyInjection\Compiler\RegisterReviewFactoryPass::class, false)) {
    class_alias(RegisterReviewFactoryPass::class, \Sylius\Bundle\ReviewBundle\DependencyInjection\Compiler\RegisterReviewFactoryPass::class);
}
