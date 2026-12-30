# Threat model

This file steers the [OSS Scanner](https://github.com/anthropics/oss-scanner). Vulnerabilities found by other means
are reported as described in [SECURITY.md](../SECURITY.md), to security@sylius.com.

## What this project does

`sylius/sylius` is the monorepo of the Sylius e-commerce framework, built on Symfony. The components
(`src/Sylius/Component`) hold the models and the business logic: orders and their processors, prices, promotions,
taxes, shipping, payments, inventory, channels, customers and users. The bundles (`src/Sylius/Bundle`) wire them into
Symfony, Doctrine and API Platform, and `src/Sylius/Abstraction/StateMachine` runs the state machines of orders,
checkouts, payments and shipments on Symfony Workflow or Winzou. Each package is split to a read-only repository
(`.github/workflows/packages_split.yaml`).

A store is a Symfony application created from Sylius-Standard. It has three entry points:

- the shop (`ShopBundle`): Twig pages and Symfony UX Live Components for the catalogue, the cart, the checkout and the
  customer account, under `/{_locale}`;
- the administration panel (`AdminBundle`) under `/admin`, where administrators manage the catalogue, orders,
  customers, promotions, channels, payment and shipping methods, and the other administrators;
- the API (`ApiBundle`, on API Platform): `/api/v2/shop` for visitors and customers, `/api/v2/admin` for administrators,
  both authenticated with JWTs from `lexik/jwt-authentication-bundle`. It is off unless `sylius_api.enabled` is set.

A payment method uses a Payum gateway (`PayumBundle`) or the payment requests of `PaymentBundle`, which
`Component/Core/src/OrderPay` drives from the shop. The root of the repository is the test application: `config/`,
`src/Kernel.php` and `templates/` follow Sylius-Standard, with the API enabled.

Every store also runs three packages that the Sylius team maintains in other repositories, installed in
`vendor/sylius/`: `sylius/resource-bundle` (the resource controllers behind most routes of the shop and the panel,
driven by the `_sylius` options of the routes), `sylius/grid-bundle` (the grids of the panel and the shop, with their
filters and sorting) and `sylius/twig-hooks` (the hooks that compose the templates). They are in scope, as described
below.

The scan is of `2.2`, the long-term support line, whose fixes are merged upwards into `2.3`. `2.3` is also supported,
but only one branch is built here: every report must say whether `2.3` is affected too. Compare the same code on that
branch (the clone has `origin/2.3`, for instance `git diff origin/2.2 origin/2.3 -- <path>`), and give a separate patch
when it differs.

## Where untrusted input enters

The attackers: an anonymous visitor, who can browse, fill a cart, check out as a guest and register; a customer reaching
for the data or the orders of another customer, or for a lower price than the store set; a third party that sends
forged payment notifications; a site that makes the browser of a customer or an administrator send requests; an
administrator reaching beyond the management of the store. Untrusted:

- Every part of the HTTP requests to the shop, the panel and the API: method, path (percent-encoded too), query,
  headers (`Host`, `Referer`, `Accept-Language`, `Authorization`), cookies, and bodies (forms, JSON-LD, merge-patch
  JSON, multipart uploads).
- In the shop: the forms (registration, login, account, address book, password reset, contact, product review, add to
  cart), the locale and currency switches, the filters and sorting of the product lists, the order token values in
  the URLs of the order and payment pages, and the Live Components of the cart, the checkout and the account. Their
  actions, the `#[LiveArg]` arguments and the writable `#[LiveProp]` values come from the client. Only the other props
  are protected by the checksum of the component.
- In the API: the IRIs and identifiers in paths and bodies, the filters and sorting of collections, the JWT, the token
  value of a cart, the commands that move an order through the checkout, the payment requests (hash, action, payload),
  and the images uploaded as avatars and as taxon or product images.
- What reaches the notify, capture and after-pay URLs of the payment gateways and the payment request endpoints.
- Text written by one party and shown to another. Customers write names, addresses, email addresses and reviews that
  the panel and the emails show. Administrators write names and descriptions of products, taxons, attributes and
  options that the shop shows.

What is trusted:

- The configuration and the code of the application: `config/`, the environment variables, `APP_SECRET`, the JWT keys
  and passphrase, the payment encryption key, the routes, the `sylius.security.*` path parameters, the templates and
  the Twig hooks.
- Administrators, to manage the store: catalogue, prices, promotions, orders, customers, channels, payment and shipping
  methods, other administrators, and impersonating customers. Sylius has no roles between administrators. An
  administrator is not trusted to run code, to read files or secrets of the server, or to reach the services and
  parameters of the container (GHSA-vhpc-rcxq-vfgr). Such a path is in scope.
- The hostnames set on channels, the payment service providers once their SDK has authenticated a response, and the
  operator who runs the console commands.
- The storage the application owns: the database, the cache pools, the session storage, the media filesystem, the
  Messenger transports and the mailer transport.

## Security properties that must hold

- A visitor or a customer never reads or changes what belongs to another customer: orders, carts, items,
  adjustments, payments, payment requests, shipments, addresses, the account itself. In the API, the query extensions
  of `Doctrine/ORM/QueryExtension/Shop`, the voters, and the state providers and processors enforce it. In the shop,
  the criteria of the routes and the Live Components enforce it. Through the Shop API, a visitor reaches an order by
  its token value only when it has no customer, its customer has no account, or it was placed as a guest. Any other
  order is reached only by its own logged-in shop user.
- The section of a request (shop, panel, shop API, admin API) is resolved from the path that the router and the
  firewalls match. No percent-encoding, case, duplicated slash or locale prefix lets a request reach a route of a
  section while escaping the checks or the filters of that section. None reaches the API when `sylius_api.enabled` is
  off.
- No firewall accepts the credentials of another. A JWT of the shop API is never accepted by the admin API, nor the
  other way around (`JwtAudienceListener`). An administrator and a customer who share an email address remain two
  separate users.
- Password reset tokens are random, expire, are used once and are bound to their user. Email verification tokens are
  random, used once and bound to their user. The links in emails take their host from the channel, never from the
  request. A changed email address must be verified again.
- The customer pays the total of the order, computed from the channel pricing, the catalog promotions, the cart
  promotions, the taxes and the shipping. The client never chooses a price, an adjustment or a total. Neither the cart
  nor the checkout changes an order once it is completed or once its payment has been handed to a gateway. A payment is
  completed only on the verified result of its gateway or by an administrator, and only for the amount of the order.
- A promotion or a coupon applies only when it is eligible: channel, dates, rules, usage limit and per-customer limit.
  The limits hold under concurrent requests.
- An order can only use payment and shipping methods that are enabled in its channel and eligible for it. A customer
  only triggers the payment request actions meant for the shop, never a refund or a cancellation.
- The shop only shows enabled channels, products, variants, taxons, locales and currencies, and only accepted reviews.
- Every value that a visitor, a customer or an administrator writes is escaped in the shop, the panel and the emails.
  Uploaded images are of the allowed types only (`sylius_core.allowed_images_mime_types`) and are stored under generated
  names.
- A redirect built from the `Referer` header or a parameter stays on the host of the request.
- Filters, sorting and search build parameterized DQL. No field, direction or value from the request is concatenated
  into a query.
- With encryption enabled, gateway configurations and payment request payloads are encrypted at rest. The shop API never
  returns them. No password, token or payment secret is written to the logs.

## Components that matter most

The paths below are under `src/Sylius`.

- Access control in the API: `Bundle/ApiBundle/Doctrine/ORM/QueryExtension`, `Bundle/ApiBundle/Security`,
  `Bundle/ApiBundle/StateProvider` and `StateProcessor`, `Bundle/ApiBundle/Context` (`TokenBasedUserContext`,
  `TokenValueBasedCartContext`), `Bundle/ApiBundle/Serializer` (denormalizers, context builders),
  `Bundle/ApiBundle/Converter/IriToIdentifierConverter`, `Bundle/ApiBundle/Doctrine/ORM/Filter`, and the resources,
  operations and serialization groups in `Bundle/ApiBundle/Resources/config/api_platform`.
- Section resolution and the API switch: `Component/Core/src/Symfony/SectionResolver/UriBasedSectionProvider`,
  `Bundle/ApiBundle/SectionResolver`, `Bundle/ApiBundle/Provider/PathPrefixProvider`,
  `Bundle/ApiBundle/EventSubscriber/KernelRequestEventSubscriber`, `Bundle/ShopBundle/Router/LocaleStrippingRouter`.
- Authentication and accounts: `config/packages/security.yaml` at the root, `Bundle/ApiBundle/EventListener`
  (`JwtAudienceListener` and the authentication success listeners), `Bundle/ApiBundle/CommandHandler/Account`,
  `Bundle/UserBundle` (controllers, user providers, reset and verification), `Component/Core/src/Security` and `Component/Core/src/Symfony/Security`
  (`UserPasswordResetter`, `UserImpersonator`, `ImpersonationVoter`),
  `Bundle/AdminBundle/Controller/ImpersonateUserController`, and the code that builds links in emails
  (`Component/Core/src/Mailer` and `Component/Core/src/Symfony/Mailer`, `Component/Core/src/Twig/ChannelUrlExtension`).
- Cart and checkout: `Bundle/ShopBundle/Twig/Component/Cart` and `Checkout`, `Bundle/ShopBundle/EventListener`
  (`OrderIntegrityChecker`, the cart blamers), the routes of `Bundle/ShopBundle/Resources/config/routing`,
  `Bundle/ApiBundle/CommandHandler/Cart` and `Checkout`, `Component/Core/src/OrderProcessing`, and the order and checkout
  state machines with their guards.
- Payments: `Component/Core/src/OrderProcessing/OrderPaymentProcessor`, `Component/Core/src/Payment`,
  `Component/Core/src/OrderPay` and `Component/Core/src/Symfony/OrderPay`, `Bundle/PaymentBundle`, `Bundle/PayumBundle`, `Bundle/ApiBundle/CommandHandler/Payment`,
  `Component/Payment/Encryption`.
- Promotions: `Component/Promotion`, `Component/Core/src/Promotion`,
  `Component/Core/src/Doctrine/ORM/Promotion/Modifier/AtomicOrderPromotionsUsageModifier`, the coupon eligibility
  checkers, and the catalog promotions.
- Uploads: `Component/Core/src/Uploader/ImageUploader`, `Component/Core/src/Symfony/Validator/Constraints/AllowedImageMimeTypes`,
  and the validation of `ProductImage`, `TaxonImage` and `AvatarImage`.
- Output and redirects: the templates of `Bundle/ShopBundle/templates` and `Bundle/AdminBundle/templates`, the emails,
  the Twig extensions and the Stimulus controllers that write HTML, `Bundle/ShopBundle/Controller/RedirectTrait`,
  `LocaleSwitchController`, `CurrencySwitchController`, `Bundle/AdminBundle/Controller/RedirectHandler`.
- Channel resolution: `Component/Channel/Context/RequestBased/HostnameBasedRequestResolver`, and the channel, locale
  and currency contexts.
- The Sylius packages of other repositories: the resource controllers, request configuration and expression handling
  of `sylius/resource-bundle`, the filters, sorting and field rendering of `sylius/grid-bundle`, and
  `sylius/twig-hooks`. A vulnerability in their code is in scope when it can be exploited through an entry point of a
  store: the shop, the panel or the API. The report names the package and its installed version
  (`composer show sylius/grid-bundle`), because the fix is released from that repository.

Less important but in scope: the grids and forms of the panel, the Live Components of `AdminBundle`, the console
commands, `Component/Core/src/Installer` and `Component/Core/src/Symfony/Installer`. Deprecated code paths are in scope as long as they ship.

## How to exercise it

The image has PHP 8.5 with the extensions of the CI, and the dependencies of the root `composer.json` in `vendor/`,
resolved to Symfony 7.4, DoctrineBundle 2 and API Platform 4. MariaDB holds the database `sylius`, migrated and filled
with the default fixtures. `APP_ENV` is `test_cached`, as in the CI, and `DATABASE_URL` points to that database. Start
the database first, then run the tests of the application at the root:

    service mariadb start
    vendor/bin/phpunit --testsuite all
    vendor/bin/phpunit tests/Api/Shop/OrdersTest.php
    vendor/bin/phpunit tests/Api/Shop/OrdersTest.php --filter it_does_not_return_an_order_created_by_a_user_authenticated_as_another_user

- `tests/Api` drives the API through the kernel. A test case extends `Sylius\Tests\Api\JsonApiTestCase`, loads Alice
  fixtures from `tests/Api/DataFixtures/ORM` with `loadFixturesFromFiles()`, which purges the database first, sends
  requests with `requestGet()`, `requestPost()`, `requestPatch()` and the like, authenticates them with
  `$this->headerBuilder()->withShopUserAuthorization($email)` or `withAdminUserAuthorization($email)`, and compares
  the responses with `tests/Api/Responses`. The users of the fixtures have the password `sylius`
  (`authentication/shop_user.yaml`, `authentication/api_administrator.yaml`, `customer.yaml`). A reproducer against
  the API goes in the test case of the resource, in `tests/Api/Shop` or `tests/Api/Admin`.
- A `WebTestCase` that calls `static::createClient()` boots the application (`App\Kernel`) and sends requests to the
  shop and the panel, as `tests/EventListener/ShopCustomerAccountSubSectionCacheControlSubscriberTest.php` does.
  `$client->loginUser($user, 'shop')` or `$client->loginUser($user, 'admin')` logs a user in. A reproducer for a page
  or a form goes in `tests/`, next to the closest test case.
- `tests/Functional` boots the application for repositories, Doctrine listeners, encryption and concurrency
  (`SequentialOrderNumberGeneratorTest`).
- Each package has its own tests, with mocks, in its `tests` directory: the Live Components of the shop, for instance,
  in `src/Sylius/Bundle/ShopBundle/tests/Twig/Component`. A reproducer for a single class goes in the test case of that
  class. Run them from the directory of the package, without the variables of the root application, with
  `.oss-scanner/package_bootstrap.php`, which adds the autoload-dev section of the package to `vendor/`:

      cd src/Sylius/Bundle/ApiBundle
      env -u APP_ENV -u DATABASE_URL /src/vendor/bin/phpunit --do-not-cache-result --bootstrap /src/.oss-scanner/package_bootstrap.php
      env -u APP_ENV -u DATABASE_URL /src/vendor/bin/phpunit --do-not-cache-result --bootstrap /src/.oss-scanner/package_bootstrap.php --filter VisitorBasedExtensionTest

- `features/` describes the behaviour of the shop, the panel and the API in Behat scenarios. The default Mink session
  runs in the kernel, so the scenarios that do not need JavaScript run without a server:
  `vendor/bin/behat --strict --tags='~@todo&&~@javascript&&~@mink:chromedriver' features/shop/account/customer_account/address_book`.
- The tests purge the database. `bin/console sylius:fixtures:load -n` fills it again, and
  `php -S 127.0.0.1:8080 -t public` serves the store: the administrator `sylius@example.com` and the customer
  `shop@example.com` have the password `sylius`, and the API administrator `api@example.com` has `sylius-api`.
- The scan runs as root, and root bypasses file permissions:
  `LocaleSetupTest::it_does_not_update_locale_if_file_is_not_writable` in CoreBundle fails for that reason.
- So that `git status` only shows the changes of a patch, Git ignores the `config/reference.php` files that Symfony
  writes in the test applications of the packages, the empty Encore manifests in `public/build` and the SQLite
  database that the tests of UserBundle create, and `src/Sylius/Bundle/AddressingBundle/test/var/db.sql`, which its
  tests rewrite, is marked `--skip-worktree`. Leave them in place when preparing a patch.

## How we rate severity

- Critical: code execution, reading files or secrets of the server, or acting as any administrator, for a visitor or a
  customer.
- High: reading or changing the orders, addresses, payments or account of another customer; becoming an administrator
  from a customer account or a forged token; taking over an account through a reset or verification link; an order
  marked as paid for less than its total; a limited promotion or coupon redeemed beyond its limits; code execution that
  needs an administrator account.
- Medium: disclosing what the shop hides (unpublished reviews, disabled products or channels); reaching the API when it
  is disabled; using a payment or shipping method outside the restrictions of the channel; a customer triggering a
  payment action meant for administrators; changing a completed order; stored XSS written by an authenticated user and
  shown to others; an injection that needs an account; an administrator reaching secrets, services or files of the
  server, or storing files that are not images; an open redirect.
- Low: XSS that only an administrator can write and only the panel shows; a token left valid after use; a check skipped
  in a narrow configuration; disclosure of non-sensitive internals.

For calibration, the published advisories were rated as follows:

- GHSA-f6mx-qxjc-55xf, a shop API JWT was accepted by the admin API for the administrator sharing the email address of
  the customer: high.
- GHSA-cqw6-3fwg-cfv4, a percent-encoded API prefix escaped the ownership filters of the shop API: high.
- GHSA-77w3-2367-7xvq and GHSA-v78h-66q4-h9px, password reset links built from the `Host` header: high.
- GHSA-vv4h-q2x8-74g4, an order enlarged after its payment was captured was marked as fully paid: high.
- GHSA-7mp4-25j8-hp5q and GHSA-h76r-rr27-3gm4, promotion and coupon usage limits bypassed by concurrent order
  completions: high.
- GHSA-2xc6-348p-c2x6, `#[LiveArg]` identifiers in the cart and checkout Live Components loaded the addresses and
  orders of other customers: high.
- GHSA-55rf-8q29-4g43, adjustments retrieved by incremental identifier through the API: high.
- GHSA-mw28-p745-4jrv, the API served under a percent-encoded prefix while disabled: medium.
- GHSA-2rv4-pjmm-7fxf, the shop API accepted any payment request action, a refund included: medium.
- GHSA-mr9r-h354-966r, shop payment requests read and updated by their hash without an ownership check: medium.
- GHSA-5597-7rmh-97q5, the cart Live Component changed or deleted a completed order: medium.
- GHSA-5mpg-w6q2-2vrw, unpublished reviews disclosed through the shop API: medium.
- GHSA-ccgh-6w73-crf8 and GHSA-6955-hrm5-c4qp, payment methods chosen outside the restriction of the channel: medium.
- GHSA-fpgw-g9hj-m43q, an email change through the shop API kept the account verified: medium.
- GHSA-xcwx-r2gw-w93m, DQL injection through the order filters of the API: medium.
- GHSA-vhpc-rcxq-vfgr, gateway configurations written by administrators were resolved as container parameters,
  services and callables: medium.
- GHSA-qf53-r587-295p, administrators could store files of any type as taxon and avatar images: medium.
- GHSA-mx4q-xxc9-pf5q, names of taxons and products rendered as HTML in the shop and the panel: medium.
- GHSA-9ffx-f77r-756w, an open redirect through the `Referer` header: medium.
- GHSA-vgh8-c6fp-7gcg, the message of a failed login rendered as HTML in the checkout: low.
- GHSA-v2f9-rv6w-vw8r, XSS through names in the panel: low.
- GHSA-mf3v-f2qq-pf9g, a password reset token kept after use: low.

## Anything to leave alone

- What administrators are trusted with: the content and the configuration of the store, impersonating customers,
  reading customer data, managing the other administrators. An administrator who reaches beyond that, as described
  above, is in scope.
- Brute force of logins and tokens, missing rate limiting, login throttling bypasses, enumeration of routes, of users,
  or of products, taxons and channels that the shop shows anyway, denial of service, timing attacks, missing
  `#[\SensitiveParameter]` attributes. Rate limiting is left to the application and its infrastructure. A token short
  or predictable enough to be guessed is in scope.
- Preconditions that are already a compromise: knowing `APP_SECRET`, the JWT keys or the payment encryption key, writing
  to the database, the cache, the session storage, the media filesystem or a Messenger transport, controlling the
  configuration or the environment.
- Bugs in the third-party dependencies (Symfony, API Platform, Doctrine, Payum and its gateways, Twig, Symfony UX,
  LiipImagine, `lexik/jwt-authentication-bundle`) and in the Sylius plugins: they are separate projects. The way Sylius
  configures and uses them is in scope. The Sylius packages listed above are not in this list.
- The fixtures and their default passwords, anything that is only available with `APP_DEBUG=1` or an `APP_ENV` other
  than `prod` (the `dev`, `test` and `test_cached` environments: the web profiler, the plaintext password hasher of the
  test configuration), the classes in `Test` namespaces, `src/Sylius/Behat`, `tests/`, the `tests` and `test`
  directories of the packages, `features/`, `.github/`, `.docker/` and `.bunnyshell/`.

## Reports

Include a reproducer written as a PHPUnit test (in `tests/Api` for the API, in `tests/` with the test client for a page
of the shop or the panel, or in the `tests` directory of the affected package for a class that needs no application),
the configuration it needs when it is not the default one, and a patch against `2.2`. Say whether `2.3` is affected too,
with its own patch when the code differs there. For a vulnerability in `sylius/resource-bundle`, `sylius/grid-bundle`
or `sylius/twig-hooks`, name the package and its installed version, and give the patch against that package.
