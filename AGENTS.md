# AGENTS.md

Guidelines for AI agents contributing to Sylius itself. If you are reading this
inside `vendor/`, you are in a project built on Sylius and none of this applies.

## Rules the tooling does not catch

- **Migrations**: every schema change needs two migrations in
  `src/Sylius/Bundle/CoreBundle/Migrations/`, one for MySQL (extends `AbstractMigration`)
  and one for PostgreSQL (extends `AbstractPostgreSQLMigration`), both from
  `Sylius\Bundle\CoreBundle\Doctrine\Migrations`. When reviewing a change that touches
  migrations, check that both exist.
- **Backward compatibility**: follow the
  [Sylius BC promise](https://docs.sylius.com/public/open-source/release-cycle/backwards-compatibility-promise).
  Do not change a method signature in an interface without a deprecation layer.
- **Doctrine mapping**: new entity properties need XML mapping in the bundle's
  `Resources/config/doctrine/`.
- **API**: resources live in `src/Sylius/Bundle/ApiBundle/Resources/config/api_platform/resources/`
  (`admin/` and `shop/`), property metadata in `properties/` next to it, serialization groups in
  `src/Sylius/Bundle/ApiBundle/Resources/config/serialization/`.
- **Components vs bundles**:
  - A component never depends on a bundle.
  - Only `AdminBundle`, `ApiBundle`, `CoreBundle`, `PayumBundle` and `ShopBundle` may depend on
    `Sylius\Component\Core` or `CoreBundle`. Every other component and bundle stays stand-alone.
- **Templates**: no hardcoded text, always translation keys. The directory structure
  under `templates/` mirrors the Twig hook names.
- Stay compatible with every PHP, Symfony and API Platform version allowed in `composer.json`.

## Tests

- Unit tests go in the `tests/` directory of the package they cover.
- API changes need a test in `tests/Api/` extending `JsonApiTestCase`.
- Behat features go in `features/`, contexts in `src/Sylius/Behat/Context/`.

## Before finishing

Run `vendor/bin/ecs`, `vendor/bin/phpstan analyse` and `vendor/bin/phpunit`.
Code style is whatever ECS enforces.
