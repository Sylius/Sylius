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

### Addressing

| Before                                                  | After                                              |
|---------------------------------------------------------|----------------------------------------------------|
| `Sylius\Component\Addressing\*`                         | `Sylius\Addressing\*`                              |
| `Sylius\Bundle\AddressingBundle\DependencyInjection\*`  | `Sylius\Addressing\Symfony\DependencyInjection\*`  |
| `Sylius\Bundle\AddressingBundle\Doctrine\*`             | `Sylius\Addressing\Doctrine\*`                     |
| `Sylius\Bundle\AddressingBundle\EventListener\*`        | `Sylius\Addressing\Symfony\EventListener\*`        |
| `Sylius\Bundle\AddressingBundle\Form\*`                 | `Sylius\Addressing\Symfony\Form\*`                 |
| `Sylius\Bundle\AddressingBundle\Repository\*`           | `Sylius\Addressing\D\Repository\*`                 |
| `Sylius\Bundle\AddressingBundle\SyliusAddressingBundle` | `Sylius\Addressing\Symfony\SyliusAddressingBundle` |
| `Sylius\Bundle\AddressingBundle\Twig\*`                 | `Sylius\Addressing\Twig\*`                         |
| `Sylius\Bundle\AddressingBundle\Validator\*`            | `Sylius\Addressing\Symfony\Validator\*`            |

If your application uses the Addressing bundle without Sylius Core and has not extended the `Address` model, update the class name
stored in the history of the addresses:

```sql
UPDATE sylius_address_log_entries SET object_class = 'Sylius\\Addressing\\Model\\Address' WHERE object_class = 'Sylius\\Component\\Addressing\\Model\\Address';
```

With PostgreSQL, write single backslashes.
