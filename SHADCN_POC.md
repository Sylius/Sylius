# PoC: Sylius admin with sylius/shadcn-admin-ui

Branch `poc/shadcn-admin-ui` (from `2.4`). ShadcnAdminUi comes from Packagist: `sylius/shadcn-admin-ui:0.14.x-dev@dev` (`dev-main`).

## Enable it

```yaml
# config/packages/sylius_shadcn_admin_ui.yaml
sylius_admin:
    ui: shadcn # default: bootstrap

sylius_shadcn_admin_ui:
    sidebar:
        variant: sidebar
    themes: ['@sylius/admin-bundle/styles/themes/sylius.css'] # complete Sylius look; or e.g. [zinc, green]
```

Plus, in the application:
- `composer require sylius/shadcn-admin-ui sylius/admin-ui symfony/asset-mapper symfonycasts/tailwind-bundle tales-from-a-dev/twig-tailwind-extra twig/html-extra`
- bundles `SyliusAdminUiBundle`, `SyliusShadcnAdminUiBundle`, `TalesFromADevTwigExtraTailwindBundle`, `SymfonycastsTailwindBundle`
- `assets/admin.js`, `assets/styles/admin.css`, `importmap.php`, `assets/controllers.json`, then `bin/console tailwind:build`

## How it works (SyliusAdminBundle)

- `sylius_admin.ui` option (`Configuration`), exposed as the `sylius.admin.ui` parameter.
- `ShadcnTemplatesPass`: with `shadcn`, `@SyliusAdmin/...` templates are first looked up in `ui/shadcn/templates/`
  (right before the bundle templates, so `templates/bundles/SyliusAdminBundle` overrides still win).
  Hook names and the twig hooks configuration of SyliusAdminBundle do not change at all.
- `ui/shadcn/templates/`: 65 templates generated from the hooks mapping Sylius ↔ ShadcnAdminUi (1:1, no conflict),
  each one only includes its `@SyliusShadcnAdminUi` counterpart; plus the Sylius-specific ones
  (sidebar with the `sylius_admin.main` menu, metatags without Inter preload, empty notifications/shop preview/sidebar toggle,
  no Encore entry for the product form).
  Every template not ported yet falls back to the Bootstrap one.
- `SyliusAdminExtension::prepend()`: prepends the ShadcnAdminUi configuration (new hookables: sidebar trigger, color themes...;
  grid templates; `<twig:shadcn:*>` prefixes) minus the hookables SyliusAdminBundle already renders, and exposes
  `ui/shadcn/assets` to AssetMapper as `@sylius/admin-bundle`.
- `ui/shadcn/assets/styles/bootstrap_bridge.css` + `bootstrap_bridge.js`: Bootstrap/Tabler classes and `data-bs-toggle`
  still used by the not-yet-ported templates, mapped onto the shadcn tokens.
- `routing.yml`: aliases `sylius_admin_ui_*` → `sylius_admin_*` (route names used by the sylius/admin-ui templates).

Dashboard sales chart: `ui/shadcn/templates/dashboard/index/content/statistics_chart.html.twig` (shadcn Card) +
the `sylius-admin--statistics-chart` Stimulus controller (`ui/shadcn/assets/controllers/`, registered through `stimulus.controller_paths`):
ApexCharts from the importmap (`bin/console importmap:require apexcharts`), colors from the `--chart-1`/`--chart-2` tokens,
redrawn on period change (live component values) and on light/dark switch.

Sylius logo: `ui/shadcn/templates/shared/helper/sylius_logo.html.twig` (inline SVG, variants `mark`, `wordmark`, `full`;
the wordmark uses `currentColor` for light/dark), used by the sidebar logo (mark + wordmark, mark only when collapsed)
and the security pages (full logo).

Sylius theme: `ui/shadcn/assets/styles/themes/sylius.css`, a complete theme (use it alone) reproducing the Sylius 2 Bootstrap admin:
Inter font (`Resources/assets/fonts`, exposed as `@sylius/admin-bundle/fonts`), navy sidebar (#1E2433) with green active items,
light gray pages (#F6F8FB) with white cards, navy dark mode (#0F1623 / #1E2433), #1A9F83 buttons / #22B99A accents,
charts in the Sylius palette (#22B99A, #4299E1...). Best with `sidebar.variant: sidebar`.

Stimulus controllers of SyliusAdminBundle (taxon tree, product taxon tree, delete taxon, slug, product positions...):
`Resources/assets/controllers` is exposed to AssetMapper, and lazy wrappers in `ui/shadcn/assets/controllers/sylius/admin_bundle/`
re-export them under their Webpack Encore identifiers (`sylius--admin-bundle--taxon-tree`...), so templates are unchanged.
The app requires their packages: `bin/console importmap:require infinite-tree slugify stimulus-use`.
`bootstrap_bridge.js` also provides a minimal `window.bootstrap.Modal` (delete taxon modal) and fixed dropdowns (tree actions).
Not wrapped: `product-attribute-autocomplete` (needs Tom Select) and `theme-switcher` (replaced by ShadcnAdminUi).

Porting a page = adding its shadcn template under `ui/shadcn/templates/` with the same path, and removing the bridge classes it used.

## Result

- Works: login, layout (sidebar/navbar/theme switcher/dark mode), all grids, dashboard (live statistics, sales chart), forms header/footer, product form (tabs, translations).
- Partial (Bootstrap markup through the bridge): order show and other resource-specific pages.
- Missing: Webpack Encore scripts of SyliusAdminBundle that are not Stimulus controllers (product image upload, gallery...), autocomplete styling, notifications, shop preview.

## Known issues

- `ui: bootstrap` with `SyliusShadcnAdminUiBundle` still registered fails: the bundle prepends a `themes` hookable configuration
  without template (it expects its `config/app.php` to be imported). Upstream fix to suggest.
- Bootstrap class names colliding with Tailwind/shadcn: `text-secondary`, `collapse` (overridden unlayered in the bridge).
- `TaxonSlugController.js` imported `./SlugController` without extension (AssetMapper requires it): now `./SlugController.js`, fine for Webpack too.
- infinite-tree fails when the click target is an `<svg>` (also with Bootstrap): `pointer-events: none` on the tree row icons.
- AdminBundle `composer.json` would need `sylius/shadcn-admin-ui` in `suggest` and a `conflict` on unsupported versions.

## Run it

```bash
MYSQL_PORT=3307 docker compose -p sylius-shadcn-poc up -d mysql
php bin/console tailwind:build --watch
symfony server:start --port=8014 --no-tls
```
