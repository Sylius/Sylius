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

### Promotion

| Before                                                        | After                                            |
|---------------------------------------------------------------|--------------------------------------------------|
| `Sylius\Component\Promotion\*`                                | `Sylius\Promotion\*`                             |
| `Sylius\Bundle\PromotionBundle\Attribute\*`                   | `Sylius\Promotion\Attribute\*`                   |
| `Sylius\Bundle\PromotionBundle\Console\*`                     | `Sylius\Promotion\Symfony\Console\*`             |
| `Sylius\Bundle\PromotionBundle\Controller\*`                  | `Sylius\Promotion\Symfony\Controller\*`          |
| `Sylius\Bundle\PromotionBundle\Criteria\CriteriaInterface`    | `Sylius\Promotion\Criteria\CriteriaInterface`    |
| `Sylius\Bundle\PromotionBundle\Criteria\DateRange`            | `Sylius\Promotion\Symfony\Criteria\DateRange`    |
| `Sylius\Bundle\PromotionBundle\Criteria\Enabled`              | `Sylius\Promotion\Criteria\Enabled`              |
| `Sylius\Bundle\PromotionBundle\DependencyInjection\*`         | `Sylius\Promotion\Symfony\DependencyInjection\*` |
| `Sylius\Bundle\PromotionBundle\DiscountApplicationCriteria\*` | `Sylius\Promotion\DiscountApplicationCriteria\*` |
| `Sylius\Bundle\PromotionBundle\Doctrine\*`                    | `Sylius\Promotion\Doctrine\*`                    |
| `Sylius\Bundle\PromotionBundle\Form\*`                        | `Sylius\Promotion\Symfony\Form\*`                |
| `Sylius\Bundle\PromotionBundle\Provider\*`                    | `Sylius\Promotion\Provider\*`                    |
| `Sylius\Bundle\PromotionBundle\SyliusPromotionBundle`         | `Sylius\Promotion\Symfony\SyliusPromotionBundle` |
| `Sylius\Bundle\PromotionBundle\Validator\*`                   | `Sylius\Promotion\Symfony\Validator\*`           |
