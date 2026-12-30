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

namespace Sylius\Taxonomy\Symfony;

use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SyliusTaxonomyBundle extends AbstractResourceBundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        LegacyNames::register($container, require $this->getPath() . '/Resources/config/legacy_names.php');
    }

    /** @return string[] */
    public function getSupportedDrivers(): array
    {
        return [
            SyliusResourceBundle::DRIVER_DOCTRINE_ORM,
            SyliusResourceBundle::DRIVER_DOCTRINE_MONGODB_ODM,
        ];
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Taxonomy\Model';
    }
}

if (!class_exists(\Sylius\Bundle\TaxonomyBundle\SyliusTaxonomyBundle::class, false)) {
    class_alias(SyliusTaxonomyBundle::class, \Sylius\Bundle\TaxonomyBundle\SyliusTaxonomyBundle::class);
}
