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

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\Core\Installer\Setup\ChannelSetup;
use Sylius\Core\Installer\Setup\ChannelSetupInterface;
use Sylius\Core\Installer\Setup\ZoneSetup;
use Sylius\Core\Installer\Setup\ZoneSetupInterface;
use Sylius\Core\Symfony\Installer\Checker\CommandDirectoryChecker;
use Sylius\Core\Symfony\Installer\Checker\SyliusRequirementsChecker;
use Sylius\Core\Symfony\Installer\Provider\DatabaseSetupCommandsProvider;
use Sylius\Core\Symfony\Installer\Provider\DatabaseSetupCommandsProviderInterface;
use Sylius\Core\Symfony\Installer\Setup\ChannelDefaultTaxZoneSetup;
use Sylius\Core\Symfony\Installer\Setup\ChannelDefaultTaxZoneSetupInterface;
use Sylius\Core\Symfony\Installer\Setup\CountrySetup;
use Sylius\Core\Symfony\Installer\Setup\CountrySetupInterface;
use Sylius\Core\Symfony\Installer\Setup\CurrencySetup;
use Sylius\Core\Symfony\Installer\Setup\CurrencySetupInterface;
use Sylius\Core\Symfony\Installer\Setup\LocaleSetup;
use Sylius\Core\Symfony\Installer\Setup\LocaleSetupInterface;

return static function (ContainerConfigurator $container) {
    $services = $container->services();
    $parameters = $container->parameters();

    $parameters->set('sylius_installer_currency', 'USD');

    $services
        ->set('sylius.checker.installer.command_directory', CommandDirectoryChecker::class)
        ->args([service('filesystem')])
    ;

    $services
        ->set('sylius.checker.installer.sylius_requirements', SyliusRequirementsChecker::class)
        ->args([service('sylius.requirements.installer.sylius')])
    ;

    $services
        ->set('sylius.provider.installer.database_setup_commands', DatabaseSetupCommandsProvider::class)
        ->args([service('doctrine.orm.entity_manager')])
    ;
    $services->alias(DatabaseSetupCommandsProviderInterface::class, 'sylius.provider.installer.database_setup_commands');

    $services
        ->set('sylius.setup.installer.currency', CurrencySetup::class)
        ->args([
            service('sylius.repository.currency'),
            service('sylius.factory.currency'),
            '%sylius_installer_currency%',
        ])
    ;
    $services->alias(CurrencySetupInterface::class, 'sylius.setup.installer.currency');

    $services
        ->set('sylius.setup.installer.locale', LocaleSetup::class)
        ->args([
            service('sylius.repository.locale'),
            service('sylius.factory.locale'),
            '%locale%',
            service('filesystem'),
        ])
    ;
    $services->alias(LocaleSetupInterface::class, 'sylius.setup.installer.locale');

    $services
        ->set('sylius.setup.installer.channel', ChannelSetup::class)
        ->args([
            service('sylius.repository.channel'),
            service('sylius.factory.channel'),
            service('sylius.manager.channel'),
        ])
    ;
    $services->alias(ChannelSetupInterface::class, 'sylius.setup.installer.channel');

    $services
        ->set('sylius.setup.installer.channel_default_tax_zone', ChannelDefaultTaxZoneSetup::class)
        ->args([
            service('sylius.repository.channel'),
            service('sylius.manager.channel'),
        ])
    ;
    $services->alias(ChannelDefaultTaxZoneSetupInterface::class, 'sylius.setup.installer.channel_default_tax_zone');

    $services
        ->set('sylius.setup.installer.country', CountrySetup::class)
        ->args([
            service('sylius.factory.country'),
            service('sylius.repository.country'),
        ])
    ;
    $services->alias(CountrySetupInterface::class, 'sylius.setup.installer.country');

    $services
        ->set('sylius.setup.installer.zone', ZoneSetup::class)
        ->args([
            service('sylius.repository.zone'),
            service('sylius.factory.zone'),
            service('sylius.factory.zone_member'),
            service('sylius.manager.zone'),
        ])
    ;
    $services->alias(ZoneSetupInterface::class, 'sylius.setup.installer.zone');
};
