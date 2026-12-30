# UPGRADE FROM `2.3` TO `2.4`

## Admin theme switcher

The theme switcher now offers light, dark and auto modes. No action is needed unless you have overridden
`@SyliusAdmin/shared/crud/common/navbar/items/theme_switcher.html.twig` or
`@SyliusAdmin/shared/layout/base/theme.html.twig`. In that case, align your templates with the new ones.

## Merge of the bundles into the components

The classes of some bundles join their component, in a shared namespace: the ones tied to Symfony live in `Sylius\<Name>\Symfony`,
and the others directly in `Sylius\<Name>`. The sections below list the packages that have moved.

The former names are kept until Sylius 3.0, so most applications do not need any change:

- the former class names are aliases of the new ones, and the bundles can still be registered with them in `config/bundles.php`;
- the service ids named after a moved class are kept as deprecated aliases: autowiring, overriding or decorating them still works;
- the form types, their extensions, the attributes, the Doctrine associations and entity listeners, the message handlers,
  and the validation and serialization files that use the former names still apply;
- the `@Sylius<Name>Bundle/Resources/...` paths and the `@Sylius<Name>` Twig namespaces have not changed.

The `Resources` directory of these bundles is now in `src/Sylius/Component/<Name>`: use the `@Sylius<Name>Bundle/Resources/...`
notation if you import one of its files with its path in `vendor/`.

Stop the Messenger workers before deploying the new version, and start them again afterwards: the messages that wait in the
transports are still handled, but a worker that runs the previous version cannot read the ones sent with the new names.

The `sylius/<name>` packages now require what the `sylius/<name>-bundle` ones did, such as `symfony/framework-bundle`
and `sylius/resource-bundle`. The latter only keep the former names.

Class names compared as strings are not covered: check your code if it compares the result of `get_class()`, `$object::class`,
`ReflectionClass::getName()` or the values of the `kernel.bundles` parameter with a former name. In particular:

- the API Platform files have to use the new name of the class in `<resource class="...">` and `<property resource="...">`;
- the unit tests that extend `TypeTestCase` and preload a form type have to use its new name.

### Payment

| Before                                                                                     | After                                                                         |
|--------------------------------------------------------------------------------------------|-------------------------------------------------------------------------------|
| `Sylius\Component\Payment\*`                                                               | `Sylius\Payment\*`                                                            |
| `Sylius\Bundle\PaymentBundle\Action\*`                                                     | `Sylius\Payment\Symfony\Action\*`                                             |
| `Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncer`                            | `Sylius\Payment\Symfony\Announcer\PaymentRequestAnnouncer`                    |
| `Sylius\Bundle\PaymentBundle\Announcer\PaymentRequestAnnouncerInterface`                   | `Sylius\Payment\Announcer\PaymentRequestAnnouncerInterface`                   |
| `Sylius\Bundle\PaymentBundle\Attribute\*`                                                  | `Sylius\Payment\Attribute\*`                                                  |
| `Sylius\Bundle\PaymentBundle\Canceller\*`                                                  | `Sylius\Payment\Canceller\*`                                                  |
| `Sylius\Bundle\PaymentBundle\Checker\*`                                                    | `Sylius\Payment\Checker\*`                                                    |
| `Sylius\Bundle\PaymentBundle\CommandHandler\*`                                             | `Sylius\Payment\Symfony\CommandHandler\*`                                     |
| `Sylius\Bundle\PaymentBundle\CommandProvider\AbstractServiceCommandProvider`               | `Sylius\Payment\Symfony\CommandProvider\AbstractServiceCommandProvider`       |
| `Sylius\Bundle\PaymentBundle\CommandProvider\ActionsCommandProvider`                       | `Sylius\Payment\Symfony\CommandProvider\ActionsCommandProvider`               |
| `Sylius\Bundle\PaymentBundle\CommandProvider\GatewayFactoryCommandProvider`                | `Sylius\Payment\Symfony\CommandProvider\GatewayFactoryCommandProvider`        |
| `Sylius\Bundle\PaymentBundle\CommandProvider\Offline\CapturePaymentRequestCommandProvider` | `Sylius\Payment\CommandProvider\Offline\CapturePaymentRequestCommandProvider` |
| `Sylius\Bundle\PaymentBundle\CommandProvider\Offline\StatusPaymentRequestCommandProvider`  | `Sylius\Payment\CommandProvider\Offline\StatusPaymentRequestCommandProvider`  |
| `Sylius\Bundle\PaymentBundle\CommandProvider\PaymentRequestCommandProviderInterface`       | `Sylius\Payment\CommandProvider\PaymentRequestCommandProviderInterface`       |
| `Sylius\Bundle\PaymentBundle\CommandProvider\ServiceProviderAwareCommandProviderInterface` | `Sylius\Payment\CommandProvider\ServiceProviderAwareCommandProviderInterface` |
| `Sylius\Bundle\PaymentBundle\Command\*`                                                    | `Sylius\Payment\Command\*`                                                    |
| `Sylius\Bundle\PaymentBundle\Console\*`                                                    | `Sylius\Payment\Symfony\Console\*`                                            |
| `Sylius\Bundle\PaymentBundle\DependencyInjection\*`                                        | `Sylius\Payment\Symfony\DependencyInjection\*`                                |
| `Sylius\Bundle\PaymentBundle\Doctrine\*`                                                   | `Sylius\Payment\Doctrine\*`                                                   |
| `Sylius\Bundle\PaymentBundle\EventListener\*`                                              | `Sylius\Payment\Doctrine\ORM\EventListener\*`                                 |
| `Sylius\Bundle\PaymentBundle\Exception\*`                                                  | `Sylius\Payment\Exception\*`                                                  |
| `Sylius\Bundle\PaymentBundle\Form\*`                                                       | `Sylius\Payment\Symfony\Form\*`                                               |
| `Sylius\Bundle\PaymentBundle\Generator\*`                                                  | `Sylius\Payment\Generator\*`                                                  |
| `Sylius\Bundle\PaymentBundle\Listener\EntityEncryptionListener`                            | `Sylius\Payment\Doctrine\ORM\EventListener\EntityEncryptionListener`          |
| `Sylius\Bundle\PaymentBundle\Listener\GatewayConfigEncryptionListener`                     | `Sylius\Payment\Doctrine\EventListener\GatewayConfigEncryptionListener`       |
| `Sylius\Bundle\PaymentBundle\Normalizer\*`                                                 | `Sylius\Payment\Symfony\Normalizer\*`                                         |
| `Sylius\Bundle\PaymentBundle\Processor\*`                                                  | `Sylius\Payment\Symfony\Processor\*`                                          |
| `Sylius\Bundle\PaymentBundle\Provider\AbstractServiceProvider`                             | `Sylius\Payment\Symfony\Provider\AbstractServiceProvider`                     |
| `Sylius\Bundle\PaymentBundle\Provider\ActionsHttpResponseProvider`                         | `Sylius\Payment\Symfony\Provider\ActionsHttpResponseProvider`                 |
| `Sylius\Bundle\PaymentBundle\Provider\CompositeNotifyPaymentProvider`                      | `Sylius\Payment\Symfony\Provider\CompositeNotifyPaymentProvider`              |
| `Sylius\Bundle\PaymentBundle\Provider\DefaultActionProvider`                               | `Sylius\Payment\Provider\DefaultActionProvider`                               |
| `Sylius\Bundle\PaymentBundle\Provider\DefaultActionProviderInterface`                      | `Sylius\Payment\Provider\DefaultActionProviderInterface`                      |
| `Sylius\Bundle\PaymentBundle\Provider\DefaultPayloadProvider`                              | `Sylius\Payment\Provider\DefaultPayloadProvider`                              |
| `Sylius\Bundle\PaymentBundle\Provider\DefaultPayloadProviderInterface`                     | `Sylius\Payment\Provider\DefaultPayloadProviderInterface`                     |
| `Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryHttpResponseProvider`                  | `Sylius\Payment\Symfony\Provider\GatewayFactoryHttpResponseProvider`          |
| `Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProvider`                          | `Sylius\Payment\Provider\GatewayFactoryNameProvider`                          |
| `Sylius\Bundle\PaymentBundle\Provider\GatewayFactoryNameProviderInterface`                 | `Sylius\Payment\Provider\GatewayFactoryNameProviderInterface`                 |
| `Sylius\Bundle\PaymentBundle\Provider\HttpResponseProviderInterface`                       | `Sylius\Payment\Symfony\Provider\HttpResponseProviderInterface`               |
| `Sylius\Bundle\PaymentBundle\Provider\NotifyPaymentProviderInterface`                      | `Sylius\Payment\Symfony\Provider\NotifyPaymentProviderInterface`              |
| `Sylius\Bundle\PaymentBundle\Provider\NotifyResponseProvider`                              | `Sylius\Payment\Symfony\Provider\NotifyResponseProvider`                      |
| `Sylius\Bundle\PaymentBundle\Provider\NotifyResponseProviderInterface`                     | `Sylius\Payment\Symfony\Provider\NotifyResponseProviderInterface`             |
| `Sylius\Bundle\PaymentBundle\Provider\PaymentRequestProvider`                              | `Sylius\Payment\Provider\PaymentRequestProvider`                              |
| `Sylius\Bundle\PaymentBundle\Provider\PaymentRequestProviderInterface`                     | `Sylius\Payment\Provider\PaymentRequestProviderInterface`                     |
| `Sylius\Bundle\PaymentBundle\Provider\ServiceProviderAwareProviderInterface`               | `Sylius\Payment\Symfony\Provider\ServiceProviderAwareProviderInterface`       |
| `Sylius\Bundle\PaymentBundle\SyliusPaymentBundle`                                          | `Sylius\Payment\Symfony\SyliusPaymentBundle`                                  |
| `Sylius\Bundle\PaymentBundle\Validator\*`                                                  | `Sylius\Payment\Symfony\Validator\*`                                          |
