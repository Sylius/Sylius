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

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\HaveNameMatching;
use Arkitect\Expression\ForClasses\Implement;
use Arkitect\Expression\ForClasses\IsFinal;
use Arkitect\Expression\ForClasses\NotDependsOnTheseNamespaces;
use Arkitect\Expression\ForClasses\ResideInOneOfTheseNamespaces;
use Arkitect\Rules\Rule;
use Sylius\Bundle\GridBundle\Grid\GridInterface;

return static function (Config $config): void {
    $testsClassSet = ClassSet::fromDir(__DIR__ . '{/tests,/src/Sylius/Bundle/*/Tests}');

    $config->add(
        $testsClassSet,
        Rule::allClasses()
            ->that(new HaveNameMatching('*Test'))
            ->should(new IsFinal())
            ->because('Tests should not be extendable'),
    );

    $config->add(
        $testsClassSet,
        Rule::allClasses()
            ->that(new Implement(GridInterface::class))
            ->should(new IsFinal())
            ->because('Grids should only be decorated'),
    );

    $separationClassSet = ClassSet::fromDir(__DIR__ . '/src/Sylius/{Component,Bundle}');

    $config->add(
        $separationClassSet,
        Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Component'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Bundle', 'Sylius\*\Symfony']))
            ->because('Components should not depend on bundles'),
        Rule::allClasses()
            ->except('Sylius\Component\Core')
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Component'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Component\Core', 'Sylius\Core']))
            ->because('Stand-alone components should not depend on Core'),
        Rule::allClasses()
            ->except(
                'Sylius\Bundle\AdminBundle',
                'Sylius\Bundle\ApiBundle',
                'Sylius\Bundle\CoreBundle',
                'Sylius\Bundle\PayumBundle',
                'Sylius\Bundle\ShopBundle',
            )
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Bundle'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Component\Core', 'Sylius\Core']))
            ->because('Stand-alone bundles should not depend on Core'),
        Rule::allClasses()
            ->except(
                'Sylius\Bundle\AdminBundle',
                'Sylius\Bundle\ApiBundle',
                'Sylius\Bundle\CoreBundle',
                'Sylius\Bundle\PayumBundle',
                'Sylius\Bundle\ShopBundle',
            )
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Bundle'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Bundle\CoreBundle', 'Sylius\Core\Symfony']))
            ->because('Stand-alone bundles should not depend on CoreBundle'),
        Rule::allClasses()
            ->except(
                'Sylius\Bundle',
                'Sylius\Component',
                'Sylius\Core',
            )
            ->that(new ResideInOneOfTheseNamespaces('Sylius'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Bundle\CoreBundle', 'Sylius\Component\Core', 'Sylius\Core']))
            ->because('Stand-alone packages should not depend on Core'),
        Rule::allClasses()
            ->except(
                'Sylius\Bundle',
                'Sylius\Component',
                'Sylius\*\Symfony',
                'Sylius\Core', // To be removed once every bundle has joined its component
            )
            ->that(new ResideInOneOfTheseNamespaces('Sylius'))
            ->should(new NotDependsOnTheseNamespaces(['Sylius\Bundle', 'Sylius\*\Symfony'], ['Sylius\Bundle\ResourceBundle']))
            ->because('Only the classes tied to Symfony should depend on bundles or on other classes tied to Symfony'),
        Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Bundle\ShopBundle'))
            ->should(new NotDependsOnTheseNamespaces(
                ['Sylius\Bundle\AdminBundle'],
                ['Sylius\Bundle\ApiBundle'],
            ))
            ->because('Shop should not depend on Admin and Api'),
        Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Bundle\AdminBundle'))
            ->should(new NotDependsOnTheseNamespaces(
                ['Sylius\Bundle\ApiBundle'],
                ['Sylius\Bundle\ShopBundle'],
            ))
            ->because('Admin should not depend on Shop and Api'),
        Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces('Sylius\Bundle\ApiBundle'))
            ->should(new NotDependsOnTheseNamespaces(
                ['Sylius\Bundle\AdminBundle'],
                ['Sylius\Bundle\ShopBundle'],
            ))
            ->because('Api should not depend on Admin and Shop'),
        Rule::allClasses()
            ->that(new Implement(GridInterface::class))
            ->should(new IsFinal())
            ->because('Grids should only be decorated'),
    );
};
