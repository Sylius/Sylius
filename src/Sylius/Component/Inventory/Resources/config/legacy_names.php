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

/** The new names of the classes, indexed by the former ones that are kept until Sylius 3.0 */
return [
    'Sylius\Bundle\InventoryBundle\DependencyInjection\Configuration' => 'Sylius\Inventory\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\InventoryBundle\DependencyInjection\SyliusInventoryExtension' => 'Sylius\Inventory\Symfony\DependencyInjection\SyliusInventoryExtension',
    'Sylius\Bundle\InventoryBundle\SyliusInventoryBundle' => 'Sylius\Inventory\Symfony\SyliusInventoryBundle',
    'Sylius\Bundle\InventoryBundle\Twig\InventoryExtension' => 'Sylius\Inventory\Twig\InventoryExtension',
    'Sylius\Bundle\InventoryBundle\Validator\Constraints\InStock' => 'Sylius\Inventory\Symfony\Validator\Constraints\InStock',
    'Sylius\Bundle\InventoryBundle\Validator\Constraints\InStockValidator' => 'Sylius\Inventory\Symfony\Validator\Constraints\InStockValidator',
    'Sylius\Component\Inventory\Checker\AvailabilityChecker' => 'Sylius\Inventory\Checker\AvailabilityChecker',
    'Sylius\Component\Inventory\Checker\AvailabilityCheckerInterface' => 'Sylius\Inventory\Checker\AvailabilityCheckerInterface',
    'Sylius\Component\Inventory\Model\InventoryUnit' => 'Sylius\Inventory\Model\InventoryUnit',
    'Sylius\Component\Inventory\Model\InventoryUnitInterface' => 'Sylius\Inventory\Model\InventoryUnitInterface',
    'Sylius\Component\Inventory\Model\StockableInterface' => 'Sylius\Inventory\Model\StockableInterface',
];
