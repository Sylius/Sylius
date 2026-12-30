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

namespace Sylius\Order\Symfony;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Sylius\Order\Symfony\DependencyInjection\Compiler\RegisterCartContextsPass;
use Sylius\Order\Symfony\DependencyInjection\Compiler\RegisterProcessorsPass;
use Sylius\Order\Symfony\DependencyInjection\Compiler\TagResettableCartContextsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SyliusOrderBundle extends AbstractResourceBundle
{
    /** @return string[] */
    public function getSupportedDrivers(): array
    {
        return [
            SyliusResourceBundle::DRIVER_DOCTRINE_ORM,
        ];
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        LegacyNames::register($container, require $this->getPath() . '/Resources/config/legacy_names.php');

        $container->addCompilerPass(new RegisterProcessorsPass());
        $container->addCompilerPass(new RegisterCartContextsPass());
        $container->addCompilerPass(new TagResettableCartContextsPass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Order\Model';
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\SyliusOrderBundle::class, false)) {
    class_alias(SyliusOrderBundle::class, \Sylius\Bundle\OrderBundle\SyliusOrderBundle::class);
}
