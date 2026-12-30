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

namespace Tests\Sylius\Abstraction\LegacyNames;

use Doctrine\Persistence\Mapping\Driver\MappingDriverChain;
use Doctrine\Persistence\Mapping\Driver\StaticPHPDriver;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Sylius\Abstraction\LegacyNames\LegacyNames;
use Symfony\Bundle\FrameworkBundle\CacheWarmer\SerializerCacheWarmer;
use Symfony\Component\Cache\Adapter\NullAdapter;
use Symfony\Component\Cache\Adapter\PhpArrayAdapter;
use Symfony\Component\DependencyInjection\Argument\IteratorArgument;
use Symfony\Component\DependencyInjection\Argument\ServiceClosureArgument;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\DependencyInjection\DependencyInjectionExtension;
use Symfony\Component\Form\FormRegistry;
use Symfony\Component\Form\ResolvedFormTypeFactory;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Handler\HandlersLocator;
use Symfony\Component\Messenger\Transport\Sender\SendersLocator;
use Symfony\Component\Serializer\Mapping\ClassMetadata as SerializerClassMetadata;
use Symfony\Component\Serializer\Mapping\Loader\LoaderChain;
use Symfony\Component\Serializer\Mapping\Loader\YamlFileLoader;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\ValidatorBuilder;
use Tests\Sylius\Abstraction\LegacyNames\Fixtures\AsThing;
use Tests\Sylius\Abstraction\LegacyNames\Fixtures\Model\Thing;
use Tests\Sylius\Abstraction\LegacyNames\Fixtures\Model\ThingInterface;
use Tests\Sylius\Abstraction\LegacyNames\Fixtures\ThingMessage;
use Tests\Sylius\Abstraction\LegacyNames\Fixtures\ThingType;

require_once __DIR__ . '/Fixtures/names.php';

#[CoversClass(LegacyNames::class)]
final class LegacyNamesTest extends TestCase
{
    private const LEGACY_THING = 'Legacy\\Model\\Thing';

    private const LEGACY_THING_INTERFACE = 'Legacy\\Model\\ThingInterface';

    private ContainerBuilder $container;

    protected function setUp(): void
    {
        $this->container = new ContainerBuilder();
        LegacyNames::register($this->container, Fixtures\NAMES);
    }

    #[Test]
    public function it_adds_its_compiler_passes_once(): void
    {
        $count = count($this->container->getCompilerPassConfig()->getBeforeOptimizationPasses());

        LegacyNames::register($this->container, ['Legacy\\Other' => 'New\\Other']);

        self::assertCount($count, $this->container->getCompilerPassConfig()->getBeforeOptimizationPasses());
        self::assertSame([...Fixtures\NAMES, 'Legacy\\Other' => 'New\\Other'], LegacyNames::all($this->container));
    }

    #[Test]
    public function it_autowires_the_former_types(): void
    {
        $this->container->register('thing', Thing::class);
        $this->container->setAlias(ThingInterface::class, 'thing');
        $this->container->setAlias(ThingInterface::class . ' $namedThing', 'thing');
        $this->container
            ->register('consumer', \ArrayObject::class)
            ->setPublic(true)
            ->setArguments([[new Reference(self::LEGACY_THING_INTERFACE), new Reference(self::LEGACY_THING_INTERFACE . ' $namedThing')]])
        ;

        $this->compileIgnoringDeprecations();

        self::assertContainsOnlyInstancesOf(Thing::class, $this->getService('consumer', \ArrayObject::class));
    }

    #[Test]
    public function it_does_not_deprecate_the_new_types(): void
    {
        $this->container->register('thing', Thing::class);
        $this->container->setAlias(ThingInterface::class, 'thing');
        $this->container->setAlias(ThingInterface::class . ' $namedThing', 'thing');
        $this->container
            ->register('consumer', \ArrayObject::class)
            ->setPublic(true)
            ->setArguments([[new Reference(ThingInterface::class), new Reference(ThingInterface::class . ' $namedThing')]])
        ;

        self::assertSame([], $this->compileIgnoringDeprecations());
    }

    #[Test]
    public function it_follows_the_service_registered_with_a_former_id(): void
    {
        $custom = new class() extends Thing {
        };
        $this->container->register('thing', Thing::class);
        $this->container->register('custom', $custom::class);
        $this->container->setAlias(ThingInterface::class, 'thing')->setPublic(true);
        $this->container->setAlias(self::LEGACY_THING_INTERFACE, 'custom')->setPublic(true);

        $this->compileIgnoringDeprecations();

        self::assertInstanceOf($custom::class, $this->container->get(ThingInterface::class));
    }

    #[Test]
    public function it_does_not_make_a_circular_reference_when_a_former_id_is_an_alias_of_the_new_one(): void
    {
        $this->container->register('thing', Thing::class);
        $this->container->setAlias(ThingInterface::class, 'thing')->setPublic(true);
        $this->container->setAlias('app.thing', ThingInterface::class);
        $this->container->setAlias(self::LEGACY_THING_INTERFACE, 'app.thing')->setPublic(true);

        $this->compileIgnoringDeprecations();

        self::assertSame($this->container->get(ThingInterface::class), $this->container->get(self::LEGACY_THING_INTERFACE));
    }

    #[Test]
    public function it_decorates_the_service_with_its_former_id(): void
    {
        $this->container->register(ThingInterface::class, Thing::class)->setPublic(true);
        $this->container
            ->register('decorator', \ArrayObject::class)
            ->setDecoratedService(self::LEGACY_THING_INTERFACE)
            ->setArguments([[new Reference('decorator.inner')]])
        ;

        $this->compileIgnoringDeprecations();

        self::assertInstanceOf(\ArrayObject::class, $this->container->get(ThingInterface::class));
    }

    #[Test]
    public function it_follows_the_services_changed_by_the_other_passes(): void
    {
        $custom = new class() extends Thing {
        };
        $this->container->register('thing', Thing::class);
        $this->container->register('custom', $custom::class);
        $this->container->setAlias(ThingInterface::class . ' $namedThing', 'thing')->setPublic(true);
        $this->container->addCompilerPass(new class() implements CompilerPassInterface {
            public function process(ContainerBuilder $container): void
            {
                $container->setAlias(ThingInterface::class . ' $namedThing', 'custom')->setPublic(true);
            }
        });

        $this->compileIgnoringDeprecations();

        self::assertInstanceOf($custom::class, $this->container->get(ThingInterface::class . ' $namedThing'));
        self::assertInstanceOf($custom::class, $this->container->get(self::LEGACY_THING_INTERFACE . ' $namedThing'));
    }

    #[Test]
    public function it_replaces_both_aliases_from_a_compiler_pass(): void
    {
        $custom = new class() extends Thing {
        };
        $this->container->register('custom', $custom::class);
        $this->container->register('composite', Thing::class);
        $this->container->setAlias(self::LEGACY_THING_INTERFACE, 'custom');

        LegacyNames::setAlias($this->container, ThingInterface::class, 'composite');

        self::assertSame('composite', (string) $this->container->getAlias(ThingInterface::class));
        self::assertSame(Thing::class, $this->container->findDefinition(self::LEGACY_THING_INTERFACE)->getClass());
        self::assertTrue($this->container->getAlias(self::LEGACY_THING_INTERFACE)->isDeprecated());
    }

    #[Test]
    public function it_gives_the_same_target_to_the_aliases_of_a_service(): void
    {
        $this->container->register('thing', Thing::class);
        $this->container->setAlias(ThingInterface::class, 'thing');
        $target = null;
        $this->container->addCompilerPass(new class($target) implements CompilerPassInterface {
            public function __construct(private ?string &$target)
            {
            }

            public function process(ContainerBuilder $container): void
            {
                $this->target = (string) $container->getAlias('Legacy\\Model\\ThingInterface');
            }
        });

        $this->compileIgnoringDeprecations();

        self::assertSame('thing', $target);
    }

    #[Test]
    public function it_autoconfigures_the_former_attributes(): void
    {
        $configurator = static function (ChildDefinition $definition): void {
            $definition->addTag('app.thing');
        };
        $this->container->registerAttributeForAutoconfiguration(AsThing::class, $configurator);
        $service = new #[\Legacy\AsThing] class() {
        };
        $this->container->register('service', $service::class)->setAutoconfigured(true)->setPublic(true);

        $this->container->compile();

        self::assertSame(['service'], array_keys($this->container->findTaggedServiceIds('app.thing')));
    }

    #[Test]
    public function it_resolves_the_former_models_of_the_resources(): void
    {
        $this->container->setParameter('sylius.resources', ['app.thing' => ['classes' => ['model' => self::LEGACY_THING]]]);
        $this->container->setParameter('app.model.thing.class', self::LEGACY_THING);
        $this->container->setParameter('app.other', self::LEGACY_THING);
        $this->container->setParameter('sylius.review.subjects', ['thing' => ['subject' => self::LEGACY_THING]]);

        $this->container->compile();

        self::assertSame(['app.thing' => ['classes' => ['model' => Thing::class]]], $this->container->getParameter('sylius.resources'));
        self::assertSame(Thing::class, $this->container->getParameter('app.model.thing.class'));
        self::assertSame(self::LEGACY_THING, $this->container->getParameter('app.other'));
        self::assertSame(['thing' => ['subject' => Thing::class]], $this->container->getParameter('sylius.review.subjects'));
    }

    #[Test]
    public function it_resolves_the_former_names_of_a_configuration(): void
    {
        self::assertSame(
            [['model' => Thing::class, 'other' => 'App\\Thing', 'enabled' => true]],
            LegacyNames::resolve($this->container, [['model' => self::LEGACY_THING, 'other' => 'App\\Thing', 'enabled' => true]]),
        );
    }

    #[Test]
    public function it_prefers_the_statuses_configured_with_the_former_exceptions(): void
    {
        $this->container->setParameter('api_platform.exception_to_status', [Thing::class => 422, 'App\\Exception' => 409, self::LEGACY_THING => 400]);

        $this->container->compile();

        self::assertSame([Thing::class => 400, 'App\\Exception' => 409], $this->container->getParameter('api_platform.exception_to_status'));
    }

    #[Test]
    public function it_allows_both_names_of_the_encrypted_classes(): void
    {
        $this->container->setParameter('sylius.encryption.allowed_classes', ['App\\Data', self::LEGACY_THING]);

        $this->container->compile();

        self::assertSame(['App\\Data', self::LEGACY_THING, Thing::class], $this->container->getParameter('sylius.encryption.allowed_classes'));
    }

    #[Test]
    public function it_resolves_the_former_target_entities(): void
    {
        $listener = $this->container
            ->register('doctrine.orm.listeners.resolve_target_entity', \stdClass::class)
            ->setPublic(true)
            ->addMethodCall('addResolveTargetEntity', [ThingInterface::class, 'App\\Thing', []])
        ;

        $this->container->compile();

        self::assertSame([
            ['addResolveTargetEntity', [ThingInterface::class, 'App\\Thing', []]],
            ['addResolveTargetEntity', [self::LEGACY_THING_INTERFACE, 'App\\Thing', []]],
            ['addResolveTargetEntity', [self::LEGACY_THING, Thing::class, []]],
        ], $listener->getMethodCalls());
    }

    #[Test]
    public function it_resolves_the_target_entities_configured_with_their_former_names(): void
    {
        $listener = $this->container
            ->register('doctrine.orm.listeners.resolve_target_entity', \stdClass::class)
            ->setPublic(true)
            ->addMethodCall('addResolveTargetEntity', [self::LEGACY_THING_INTERFACE, 'App\\Thing', []])
        ;

        $this->container->compile();

        self::assertContains(['addResolveTargetEntity', [ThingInterface::class, 'App\\Thing', []]], $listener->getMethodCalls());
    }

    #[Test]
    public function it_applies_the_last_target_entity_to_both_names(): void
    {
        $listener = $this->container
            ->register('doctrine.orm.listeners.resolve_target_entity', \stdClass::class)
            ->setPublic(true)
            ->addMethodCall('addResolveTargetEntity', [ThingInterface::class, Thing::class, []])
            ->addMethodCall('addResolveTargetEntity', [self::LEGACY_THING_INTERFACE, 'App\\Thing', []])
        ;

        $this->container->compile();

        self::assertContains(['addResolveTargetEntity', [ThingInterface::class, 'App\\Thing', []]], $listener->getMethodCalls());
    }

    #[Test]
    public function it_manages_the_former_models_when_the_new_ones_are_managed(): void
    {
        $this->container->setParameter('doctrine.entity_managers', ['default' => 'doctrine.orm.default_entity_manager']);
        $this->container->register('doctrine.orm.listeners.resolve_target_entity', \stdClass::class);
        $managed = new class() extends StaticPHPDriver {
            public function __construct()
            {
                parent::__construct([]);
            }

            public function isTransient(string $className): bool
            {
                return Thing::class !== $className;
            }
        };
        $this->container
            ->register('doctrine.orm.default_metadata_driver', MappingDriverChain::class)
            ->setPublic(true)
            ->addMethodCall('addDriver', [new Definition($managed::class), 'Tests\\Sylius'])
        ;

        $this->container->compile();
        $driver = $this->getService('doctrine.orm.default_metadata_driver', MappingDriverChain::class);

        self::assertFalse($driver->isTransient(self::LEGACY_THING));
        self::assertTrue($driver->isTransient('Legacy\\Other'));
    }

    #[Test]
    public function it_attaches_the_entity_listeners_of_the_former_entities(): void
    {
        $listener = $this->container
            ->register('listener', \stdClass::class)
            ->setPublic(true)
            ->addTag('doctrine.orm.entity_listener', ['event' => 'postPersist', 'entity' => self::LEGACY_THING])
        ;

        $this->container->compile();

        self::assertSame([['event' => 'postPersist', 'entity' => Thing::class]], $listener->getTag('doctrine.orm.entity_listener'));
    }

    /** @param array<string, mixed> $attributes */
    #[Test]
    #[TestWith(['validator.attribute_metadata', ['for' => self::LEGACY_THING], ['for' => Thing::class]])]
    #[TestWith(['serializer.attribute_metadata', ['for' => self::LEGACY_THING], ['for' => Thing::class]])]
    #[TestWith(['messenger.message_handler', ['priority' => 100], ['priority' => 100, 'handles' => ThingMessage::class]])]
    #[TestWith(['form.type_extension', ['priority' => -5], ['priority' => -5, 'extended_type' => ThingType::class]])]
    public function it_resolves_the_former_names_of_the_tags(string $tag, array $attributes, array $expectedAttributes): void
    {
        $service = new class() extends AbstractTypeExtension {
            public function __invoke(\Legacy\ThingMessage $message): void
            {
            }

            public static function getExtendedTypes(): iterable
            {
                return ['Legacy\\ThingType'];
            }
        };
        $definition = $this->container->register('service', $service::class)->setPublic(true)->addTag($tag, $attributes);

        $this->container->compile();

        self::assertSame([$expectedAttributes], $definition->getTag($tag));
    }

    #[Test]
    public function it_finds_the_form_types_and_their_extensions_with_the_former_names(): void
    {
        $typeExtension = new class() extends AbstractTypeExtension {
            public static function getExtendedTypes(): iterable
            {
                return ['Legacy\\ThingType'];
            }
        };
        $this->container->register('type', ThingType::class)->setArguments(['value']);
        $this->container->register('type_extension', $typeExtension::class);
        $this->container
            ->register('form.extension', DependencyInjectionExtension::class)
            ->setArguments([
                new Definition(ServiceLocator::class, [[ThingType::class => new ServiceClosureArgument(new Reference('type'))]]),
                ['Legacy\\ThingType' => [new Reference('type_extension')]],
                [],
            ])
        ;
        $this->container
            ->register('form.registry', FormRegistry::class)
            ->setPublic(true)
            ->setArguments([[new Reference('form.extension')], new Definition(ResolvedFormTypeFactory::class)])
        ;

        $this->container->compile();
        $registry = $this->getService('form.registry', FormRegistry::class);

        self::assertInstanceOf(ThingType::class, $registry->getType('Legacy\\ThingType')->getInnerType());
        self::assertCount(1, $registry->getType(ThingType::class)->getTypeExtensions());
    }

    #[Test]
    public function it_applies_the_validation_files_of_the_former_classes_once(): void
    {
        $this->container
            ->register('validator.builder', ValidatorBuilder::class)
            ->setFactory([Validation::class, 'createValidatorBuilder'])
            ->setPublic(true)
            ->addMethodCall('addXmlMappings', [[__DIR__ . '/Fixtures/validation.xml']])
            ->addMethodCall('addYamlMappings', [[__DIR__ . '/Fixtures/validation.yaml', __DIR__ . '/Fixtures/new_validation.yaml']])
        ;

        $this->container->compile();
        $violations = $this->getService('validator.builder', ValidatorBuilder::class)->getValidator()->validate(new Thing());

        // The constraint on the code is configured twice, for each name of the class
        self::assertSame(
            ['code', 'code', 'name'],
            $this->sort(array_map(static fn ($violation): string => $violation->getPropertyPath(), iterator_to_array($violations))),
        );
    }

    #[Test]
    public function it_applies_the_serialization_files_of_the_former_classes(): void
    {
        $loaders = [
            new Definition(YamlFileLoader::class, [__DIR__ . '/Fixtures/new_serialization.yaml']),
            new Definition(YamlFileLoader::class, [__DIR__ . '/Fixtures/serialization.yaml']),
        ];
        $file = sys_get_temp_dir() . '/sylius_legacy_names/' . uniqid() . '.php';
        $this->container->register('serializer.mapping.chain_loader', LoaderChain::class)->setPublic(true)->setArguments([$loaders]);
        $this->container->register('serializer.mapping.cache_warmer', SerializerCacheWarmer::class)->setPublic(true)->setArguments([$loaders, $file]);

        $this->container->compile();
        $metadata = new SerializerClassMetadata(Thing::class);
        $this->getService('serializer.mapping.chain_loader', LoaderChain::class)->loadClassMetadata($metadata);
        $this->getService('serializer.mapping.cache_warmer', SerializerCacheWarmer::class)->warmUp(\dirname($file), \dirname($file));
        $cache = new PhpArrayAdapter($file, new NullAdapter());
        $warmedMetadata = $cache->getItem(rawurlencode(strtr(Thing::class, '\\', '_')))->get();

        self::assertInstanceOf(SerializerClassMetadata::class, $warmedMetadata);
        foreach ([$metadata, $warmedMetadata] as $classMetadata) {
            self::assertSame(['new', 'legacy'], $classMetadata->getAttributesMetadata()['name']->getGroups());
            self::assertSame('legacy_name', $classMetadata->getAttributesMetadata()['name']->getSerializedName());
            self::assertSame(['legacy'], $classMetadata->getAttributesMetadata()['code']->getGroups());
        }
    }

    #[Test]
    public function it_handles_and_routes_the_former_messages(): void
    {
        $this->container->register('bus', \stdClass::class)->addTag('messenger.bus');
        $handler = static fn (ThingMessage $message): null => null;
        $this->container->register('handler', \Closure::class)->setSynthetic(true)->setPublic(true);
        $this->container
            ->register('bus.messenger.handlers_locator', HandlersLocator::class)
            ->setPublic(true)
            ->setArguments([['Legacy\\ThingMessage' => new IteratorArgument([new Reference('handler')])]])
        ;
        $senders = $this->container
            ->register('messenger.senders_locator', SendersLocator::class)
            ->setPublic(true)
            ->setArguments([[ThingMessage::class => ['main'], 'Legacy\\ThingMessage' => ['async']], new Definition(ServiceLocator::class, [[]])])
        ;

        $this->container->compile();
        $this->container->set('handler', $handler);
        $handlers = $this->getService('bus.messenger.handlers_locator', HandlersLocator::class)->getHandlers(new Envelope(new ThingMessage()));

        self::assertCount(1, iterator_to_array($handlers));
        self::assertSame(['async'], $senders->getArgument(0)[ThingMessage::class]);
    }

    #[Test]
    public function it_routes_the_messages_of_the_former_namespaces(): void
    {
        LegacyNames::register($this->container, [
            'Sylius\\Bundle\\ThingBundle\\Command\\Pay' => 'Sylius\\Thing\\Command\\Pay',
            'Sylius\\Component\\Thing\\Event\\Created' => 'Sylius\\Thing\\Event\\Created',
        ]);
        $senders = $this->container
            ->register('messenger.senders_locator', SendersLocator::class)
            ->setPublic(true)
            ->setArguments([['Sylius\\Component\\Thing\\Event\\*' => ['async'], 'Sylius\\Bundle\\ThingBundle\\*' => ['sync']], new Definition(ServiceLocator::class, [[]])])
        ;

        $this->container->compile();

        self::assertSame(['async'], $senders->getArgument(0)['Sylius\\Thing\\Event\\*']);
        self::assertSame(['sync'], $senders->getArgument(0)['Sylius\\Thing\\*']);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    private function getService(string $id, string $class): object
    {
        $service = $this->container->get($id);
        self::assertInstanceOf($class, $service);

        return $service;
    }

    /**
     * @param string[] $values
     *
     * @return string[]
     */
    private function sort(array $values): array
    {
        sort($values);

        return $values;
    }

    /** @return string[] The deprecations */
    private function compileIgnoringDeprecations(): array
    {
        $deprecations = [];
        set_error_handler(static function (int $type, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, \E_USER_DEPRECATED);

        try {
            $this->container->compile();
        } finally {
            restore_error_handler();
        }

        return $deprecations;
    }
}
