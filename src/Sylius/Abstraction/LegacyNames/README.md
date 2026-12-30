LegacyNamesAbstraction
======================

Keeps the former names of the moved Sylius classes working until Sylius 3.0, where class aliases are not enough: service ids,
Doctrine associations and entity listeners, form types, attributes, messages, and mapping files.

A bundle registers the names of its classes when it is built:

```php
LegacyNames::register($container, [
    'Sylius\Component\Locale\Context\LocaleContextInterface' => 'Sylius\Locale\Context\LocaleContextInterface',
]);
```

Sylius
------

<p align="center">
    <a href="https://sylius.com" target="_blank">
        <picture>
          <source media="(prefers-color-scheme: dark)" srcset="https://media.sylius.com/sylius-logo-800-dark.png">
          <source media="(prefers-color-scheme: light)" srcset="https://media.sylius.com/sylius-logo-800.png">
          <img alt="Sylius Logo." src="https://media.sylius.com/sylius-logo-800.png">
        </picture>
    </a>
</p>

Sylius is an Open Source eCommerce solution built from decoupled components with powerful API and the highest quality code. [Read more on sylius.com](https://sylius.com).

Documentation
-------------

Documentation is available on [**docs.sylius.com**](https://docs.sylius.com).

Contributing
------------

[This page](https://docs.sylius.com/en/latest/contributing/index.html) contains all the information about contributing to Sylius.

Follow Sylius' Development
--------------------------

If you want to keep up with the updates and latest features, follow us on the following channels:

* [Official Blog](https://sylius.com/blog)
* [Sylius on Twitter](https://twitter.com/Sylius)
* [Sylius on Facebook](https://facebook.com/SyliusEcommerce)

Bug tracking
------------

Sylius uses [GitHub issues](https://github.com/Sylius/Sylius/issues).
If you have found bug, please create an issue.

MIT License
-----------

License can be found [here](https://github.com/Sylius/Sylius/blob/master/LICENSE).

Authors
-------

See the list of [contributors](https://github.com/Sylius/Sylius/contributors).

Testing
-----------------------

To run tests:
```bash
(cd src/Sylius/Abstraction/LegacyNames && vendor/bin/phpunit)
```
