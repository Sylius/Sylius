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

namespace Sylius\Core\Symfony;

use Doctrine\Inflector\InflectorFactory;
use Doctrine\Inflector\Rules\Patterns;
use Doctrine\Inflector\Rules\Ruleset;
use Doctrine\Inflector\Rules\Substitution;
use Doctrine\Inflector\Rules\Substitutions;
use Doctrine\Inflector\Rules\Transformations;
use Doctrine\Inflector\Rules\Word;
use Doctrine\ORM\Query;
use Sylius\Abstraction\LegacyNames\LegacyNames;
use Sylius\Bundle\ResourceBundle\AbstractResourceBundle;
use Sylius\Bundle\ResourceBundle\SyliusResourceBundle;
use Sylius\Core\Doctrine\ORM\SqlWalker\OrderByIdentifierSqlWalker;
use Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\ResolveShopUserTargetEntityPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\Symfony5AuthenticationManagerPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\BackwardsCompatibility\Symfony6PrivateServicesPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\CheckStatisticsOrdersTotalsProviderTypePass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\CircularDependencyBreakingErrorListenerPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\IgnoreAnnotationsPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\LazyCacheWarmupPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\OverrideResourceControllerStateMachinePass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\RegisterTaxCalculationStrategiesPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\RegisterUriBasedSectionResolverPass;
use Sylius\Core\Symfony\DependencyInjection\Compiler\TranslatableEntityLocalePass;
use Sylius\Resource\Metadata\Metadata;
use Sylius\Telemetry\LoadTelemetryServicesPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SyliusCoreBundle extends AbstractResourceBundle
{
    public const VERSION = '2.4.0-DEV';

    public const VERSION_ID = '20400';

    public const MAJOR_VERSION = '2';

    public const MINOR_VERSION = '4';

    public const RELEASE_VERSION = '0';

    public const EXTRA_VERSION = 'DEV';

    /** @return string[] */
    public function getSupportedDrivers(): array
    {
        return [
            SyliusResourceBundle::DRIVER_DOCTRINE_ORM,
        ];
    }

    public function boot(): void
    {
        parent::boot();

        if ($this->container->getParameter('sylius_core.order_by_identifier')) {
            $this->setDefaultOutputWalker(OrderByIdentifierSqlWalker::class);
        }

        $factory = InflectorFactory::create();
        $factory->withPluralRules(new Ruleset(
            new Transformations(),
            new Patterns(),
            new Substitutions(new Substitution(new Word('taxon'), new Word('taxons'))),
        ));
        $inflector = $factory->build();

        Metadata::setInflector($inflector);
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        LegacyNames::register($container, require $this->getPath() . '/Resources/config/legacy_names.php');

        $container->addCompilerPass(new CircularDependencyBreakingErrorListenerPass());
        $container->addCompilerPass(new IgnoreAnnotationsPass());
        $container->addCompilerPass(new LazyCacheWarmupPass());
        $container->addCompilerPass(new RegisterTaxCalculationStrategiesPass());
        $container->addCompilerPass(new RegisterUriBasedSectionResolverPass());
        $container->addCompilerPass(new ResolveShopUserTargetEntityPass());
        $container->addCompilerPass(new Symfony5AuthenticationManagerPass());
        $container->addCompilerPass(new Symfony6PrivateServicesPass());
        $container->addCompilerPass(new TranslatableEntityLocalePass());
        $container->addCompilerPass(new CheckStatisticsOrdersTotalsProviderTypePass());
        $container->addCompilerPass(new OverrideResourceControllerStateMachinePass(), priority: -1024);
        $container->addCompilerPass(new LoadTelemetryServicesPass());
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 2);
    }

    protected function getModelNamespace(): string
    {
        return 'Sylius\Core\Model';
    }

    private function setDefaultOutputWalker(string $outputWalkerClass): void
    {
        $this->container
            ->get('doctrine.orm.entity_manager')
            ->getConfiguration()
            ->setDefaultQueryHint(
                Query::HINT_CUSTOM_TREE_WALKERS,
                [$outputWalkerClass],
            )
        ;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\SyliusCoreBundle::class, false)) {
    class_alias(SyliusCoreBundle::class, \Sylius\Bundle\CoreBundle\SyliusCoreBundle::class);
}
