# AGENTS.md

Guidelines for AI agents contributing to Sylius itself. If you are reading this
inside `vendor/`, you are in a project built on Sylius and none of this applies.

## Rules the tooling does not catch

- **Migrations**: every schema change needs two migrations in
  `src/Sylius/Bundle/CoreBundle/Migrations/`, one for MySQL (extends `AbstractMigration`)
  and one for PostgreSQL (extends `AbstractPostgreSQLMigration`), both from
  `Sylius\Bundle\CoreBundle\Doctrine\Migrations`. When reviewing a change that touches
  migrations, check that both exist.
- **Backward compatibility**: follow the Sylius BC policy. Do not change a method
  signature in an interface without a deprecation layer.
- **Doctrine mapping**: new entity properties need XML mapping in the bundle's
  `Resources/config/doctrine/`.
- **API**: resources live in `src/Sylius/Bundle/ApiBundle/Resources/config/api_platform/resources/`
  (`admin/` and `shop/`), serialization groups in `properties/` next to it.
- **Components vs bundles**: components must not depend on Symfony; bundles can.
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
