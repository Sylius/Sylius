# UPGRADE FROM `2.3.4` TO `2.3.5`

This is a **security release**. Updating is strongly recommended.

## Security fixes

### [Admin] Taxon names are escaped in the whole row of the taxon tree (Medium)

The taxon tree of the administration panel now escapes quotes in the taxon name it inserts into a row, and inserts
the name in one step. A name is shown exactly as it was saved, also when it contains quotes, `$` sequences or the
`__TAXON_ID__` and `__TAXON_NAME__` markers of the row template.

**Action required.** The change is in `TaxonTreeController.js` of the AdminBundle, so it takes effect only after the
assets of the administration panel are rebuilt. After updating, run `yarn install` and `yarn build`.

If you have replaced `TaxonTreeController.js` with your own copy, apply the same change to it. A customised row
template needs no changes.

1. The `Sylius\Bundle\AdminBundle\Twig\Component\Product\ProductAttributeAutocompleteComponent` constructor accepts
   a `Symfony\Component\Routing\Generator\UrlGeneratorInterface` as an optional second argument. If you define
   this service yourself, pass the `router` service to it: without it, the attribute search on the product form
   does not work with `symfony/ux-autocomplete` 2.36.5, 3.9.1 or newer.

# UPGRADE FROM `2.3.3` TO `2.3.4`

### Telemetry moved to `sylius/telemetry`

Telemetry has been extracted from Sylius core to the `sylius/telemetry` package (`^1.1`), which is
installed automatically. Collected data and configuration are unchanged: `SYLIUS_TELEMETRY_ENABLED`,
the other `SYLIUS_TELEMETRY_*` variables and the `sylius_core.telemetry` node work as before.

The internal classes `Sylius\Bundle\CoreBundle\Telemetry\*`, `Sylius\Component\Core\Telemetry\*`
and `Sylius\Bundle\CoreBundle\EventListener\TelemetryNoticeListener` have been removed;
their counterparts live in the `Sylius\Telemetry\` namespace. Service ids (`sylius.telemetry.*`) and tags
(`sylius.telemetry.*_data_provider`, `sylius.telemetry.collector`) are unchanged.

# UPGRADE FROM `2.3.2` TO `2.3.3`

This is a **security release**. Updating is strongly recommended.

## Security fixes

### [API] Changing the e-mail address of a customer requires a new verification (Medium)

`PUT /api/v2/shop/customers/{id}` now uses `Sylius\Bundle\ApiBundle\StateProcessor\Shop\Customer\PersistProcessor`
(`sylius_api.state_processor.shop.customer.persist`). When the e-mail address in the request differs from the current
one:

- the shop user is no longer verified,
- on a channel with **Account verification required** enabled, the shop user is also disabled and the account
  verification e-mail is sent to the new address. The customer cannot obtain a new API token or log in until the
  address is verified.

A request that does not change the e-mail address behaves as before.

**Action required if you have a client application using the Shop API.** After a successful e-mail change on a
channel that requires account verification, tell the customer to confirm the new address, and expect
`POST /api/v2/shop/customers/token` to be refused for that account until then.

If you have replaced the processor of the `PUT /api/v2/shop/customers/{id}` operation in your application, your
configuration takes precedence and the new behaviour does not apply: call or decorate
`sylius_api.state_processor.shop.customer.persist` from your processor.

### [Admin] Uploaded taxon and avatar images are validated before they are stored (Medium)

`POST /api/v2/admin/taxons/{code}/images` and `POST /api/v2/admin/administrators/{id}/avatar-image` now validate the
uploaded file with the constraints defined for `Sylius\Component\Core\Model\TaxonImage` and
`Sylius\Component\Core\Model\AvatarImage` before it is uploaded. A request with a file that is not a JPEG, PNG, GIF or
WebP image, or that exceeds the size limit, is rejected with `422 Unprocessable Content` and nothing is written to the
filesystem. The administrator form in the administration panel validates the avatar in the same way and shows the
violation on the avatar field. The accepted types are those configured in `sylius_core.allowed_images_mime_types`.

Files that are already stored are not modified. Review the media directory for files that are not images.

#### Constructor signature changes

1. The constructor of `Sylius\Bundle\ApiBundle\StateProcessor\Admin\TaxonImage\PersistProcessor` has been extended with
   two new arguments:

```php
    public function __construct(
        private ProcessorInterface $processor,
        private ImageCreatorInterface $taxonImageCreator,
+       private ValidatorInterface $validator,
+       private string $taxonImageClass,
    )
```

2. The constructor of `Sylius\Bundle\ApiBundle\StateProcessor\Admin\AvatarImage\PersistProcessor` has been extended with
   a new argument:

```php
    public function __construct(
        private ProcessorInterface $processor,
        private ImageCreatorInterface $avatarImageCreator,
        private AvatarImageRepositoryInterface $avatarImageRepository,
+       private ValidatorInterface $validator,
    )
```

If you instantiate or decorate these services with your own service definition, pass the new arguments.

### [Admin] Gateway configuration values are validated before they are stored (Medium)

The gateway configuration is now validated with the `Sylius\Bundle\PaymentBundle\Validator\Constraints\SafeGatewayConfigValues` constraint, both in the
administration panel and in `POST` and `PUT /api/v2/admin/payment-methods`. A payment method is rejected with a
violation on the gateway configuration when any of its values is:

- a string wrapped in `%`, such as a reference to a container parameter or an environment variable,
- a string starting with `@`,
- a callable: the name of a PHP function, a `Class::method` string or a `["Class", "method"]` array.

Configurations that are already stored are not modified, but a payment method holding such a value cannot be saved
again until the value is changed. If a stored configuration refers to a parameter or an environment variable, put the
resolved value in the configuration instead, or provide it in the configuration of the gateway factory in your
application.

## Promotions

The `version` field of `Sylius\Component\Core\Model\Promotion` and `Sylius\Component\Core\Model\PromotionCoupon` is no longer used for optimistic locking.

The following methods have been deprecated and will be removed together with the `version` column in Sylius 3.0:

- `Sylius\Component\Core\Model\Promotion::getVersion()`
- `Sylius\Component\Core\Model\Promotion::setVersion()`
- `Sylius\Component\Core\Model\PromotionCoupon::getVersion()`
- `Sylius\Component\Core\Model\PromotionCoupon::setVersion()`

`Sylius\Component\Core\Model\PromotionInterface` and `Sylius\Component\Core\Model\PromotionCouponInterface` will no longer extend `Sylius\Resource\Model\VersionedInterface` in Sylius 3.0.

# UPGRADE FROM `2.3.1` TO `2.3.2`

This is a **security release**. Updating is strongly recommended.

## Security fixes

### [Shop] Host header injection in the e-mail links of a channel without a hostname (High)

The link in the shop password-reset e-mail is built by the `sylius_channel_url` Twig function
(`Sylius\Bundle\CoreBundle\Twig\ChannelUrlExtension`) from the channel's configured `hostname`. When that field was
empty, the function fell back to the scheme and host of the incoming request. Triggering the e-mail requires nothing
but the customer's e-mail address and a single unauthenticated request to `/{_locale}/forgotten-password` or
`POST /api/v2/shop/customers/reset-password`, so on a single-channel store whose channel has no hostname an attacker
could make the link point at a domain of their choosing with a spoofed `Host` header, and capture the reset token when
the customer clicked it.

This corrects the statement in the `2.2.9` notes in `UPGRADE-2.2.md` that the shop-side password reset was never affected: it is
safe only when the channel has a hostname.

The request host is now used only when `framework.trusted_hosts` is configured, because Symfony then rejects any
request whose `Host` does not match before Sylius runs. Otherwise, when the channel has no hostname, the function
returns the path alone.

**Action required if any of your channels has no hostname.** On such a store, without `trusted_hosts`, every link in
every e-mail becomes a relative path after this update, the password-reset button included, and a relative link in an
e-mail leads nowhere. Before updating, do at least one of the following (both are recommended):

1. Set the hostname on each channel: **Configuration > Channels**, edit the channel, fill in **Hostname**
   (for example `shop.example.com`) and save.
2. Configure trusted hosts with a strict pattern for your domain(s). A permissive pattern such as `.*` satisfies the
   check but restores the vulnerable behaviour:

   ```yaml
   # config/packages/framework.yaml
   framework:
       trusted_hosts: ['^shop\.example\.com$']
   ```

   The same setting is available without touching `config/`: `SYMFONY_TRUSTED_HOSTS='^shop\.example\.com$'` in
   `.env.local`. Clear the cache afterwards.

`framework.trusted_proxies` is not a substitute. It tells Symfony which `X-Forwarded-*` headers to trust and does not
validate the host; adding `x-forwarded-host` to `trusted_headers` without `trusted_hosts` makes the problem worse.

If every channel in your store has a hostname, nothing changes for you.

If a channel has no hostname, the link can only be built from the current HTTP request. Where there is no request,
for example in a console command or a Messenger worker that renders e-mails, the function now returns a relative path
(before this fix it used `framework.router.default_uri`). `trusted_hosts` does not help there. If you render e-mails
outside a request, set the hostname on the channel.

**Changes in `Sylius\Bundle\CoreBundle\Twig\ChannelUrlExtension`:**

```diff
 public function __construct(
     ChannelContextInterface $channelContext,
     UrlHelper $urlHelper,
     bool $unsecuredUrls = false,
+    ?RequestStack $requestStack = null,
 )
```

The `sylius.twig.extension.channel_url` service now passes `request_stack` as the fourth argument. If you have
overwritten that service or its arguments, add the argument, otherwise the extension cannot see the request and returns
relative paths whenever the channel has no hostname.

### [Core] Promotion and coupon usage limits could be exceeded by concurrent checkouts (High)

Sylius 2.3.0 replaced the conditional `UPDATE` that enforced promotion and coupon usage limits at checkout with an
optimistic lock in `Sylius\Bundle\CoreBundle\Doctrine\ORM\Promotion\Modifier\AtomicOrderPromotionsUsageModifier`.
The entity was refreshed from the database and then locked with its own, just refreshed version, so the lock could
never fail and the limits were not checked again. Several carts completed at the same time could all redeem a
single-use promotion or coupon, and one customer could exceed the per-customer coupon limit, reintroducing
[CVE-2026-31824](https://github.com/Sylius/Sylius/security/advisories/GHSA-7mp4-25j8-hp5q) that 2.2 had fixed.

The modifier again increments the promotion counter with a conditional `UPDATE` that succeeds only while the counter is
below the limit, locks the coupon row with `SELECT ... FOR UPDATE` and re-checks its global and per-customer limits
under that lock before incrementing. The `trackUsage`, `trackUsageSince` and `reusableFromCancelledOrders` settings
introduced in 2.3 are respected.

What changes for integrators and customisations:

1. A checkout that loses the race now fails with HTTP 409 (`PromotionUsageLimitReachedException`) at the moment the
   counter is incremented. Clients that automate checkout should expect that response and retry or inform the
   customer.
2. `AtomicOrderPromotionsUsageModifier` no longer delegates to the service it decorates
   (`sylius.modifier.promotion.order_usage`). A decorator or replacement of that inner service is bypassed; customise
   `sylius.modifier.promotion.order_usage.atomic` instead.
3. The counters are updated with SQL against the `sylius_promotion`, `sylius_promotion_coupon` and `sylius_order`
   tables. Applications that renamed those tables need their own modifier.

The constructor of `AtomicOrderPromotionsUsageModifier` is unchanged.

### [API] Payment request could be created with a payment method not available for the order (Medium)

`POST /api/v2/shop/orders/{tokenValue}/payment-requests` accepted any `paymentMethodCode` that exists in the store,
including payment methods that are disabled or not assigned to the order's channel, so a customer or a guest holding
the order token could route the payment of their own order through a gateway the merchant did not offer there. The
sibling endpoints for choosing and changing a payment method already rejected such methods with HTTP 422.

The `AddPaymentRequest` command is now validated by the same `ChosenPaymentMethodEligibility` constraint and the
endpoint answers 422 for a method that is not available for the payment. `AddPaymentRequestHandler` additionally
re-checks the method against `PaymentMethodsResolverInterface` and throws `PaymentMethodNotFoundException` when it is
not supported, which covers commands dispatched directly on the command bus.

**Changes in `Sylius\Bundle\ApiBundle\CommandHandler\Payment\AddPaymentRequestHandler`:**

```diff
 public function __construct(
     ...
     private ?UserContextInterface $userContext = null,
+    private ?PaymentMethodsResolverInterface $paymentMethodsResolver = null,
 )
```

The `sylius_api.command_handler.payment.add_payment_request` service now passes `sylius.resolver.payment_methods` as
the last argument. If you have overwritten that service or its arguments, add the argument. Without it the HTTP
endpoint is still protected by the validator, but the handler-level check is skipped.

# UPGRADE FROM `2.2` TO `2.3`

## Security

1. The `sylius.user_checker.enabled` service (`Sylius\Component\User\Security\Checker\EnabledUserChecker`) is **no longer tagged** for the `shop` firewall.

   It has been replaced by two new checkers on the `shop` firewall:

   - `sylius.user_checker.verification_aware_enabled` (`Sylius\Bundle\CoreBundle\Security\Checker\VerificationAwareEnabledUserChecker`, priority 100) — behaves like `EnabledUserChecker` except it allows users with a pending email verification (channel requires verification and `verifiedAt` is `null`) to pass the pre-authentication check, so the password is validated and the "not verified" message is shown.
   - `sylius.user_checker.email_verification` (`Sylius\Bundle\CoreBundle\Security\Checker\EmailVerificationUserChecker`, priority 50) — throws a `sylius.user.email_not_verified` error after successful password validation when the user has not verified their email on a channel that requires verification.

   If you have decorated or replaced `sylius.user_checker.enabled` specifically for the `shop` firewall, migrate your customization to `sylius.user_checker.verification_aware_enabled` instead.

## Promotions

1. A new `trackUsage` field has been added to promotions and promotion coupons. ([#18966](https://github.com/Sylius/Sylius/pull/18966))

   When `trackUsage` is disabled, the usage counter is neither incremented nor decremented when an order is placed or cancelled.
   This allows promotions and coupons to be used without affecting their usage statistics.

   The following methods have been added to their respective interfaces:

   - `Sylius\Component\Promotion\Model\PromotionInterface`:

     ```php
     public function isTrackUsage(): bool;
     public function setTrackUsage(bool $trackUsage): void;
     ```

   - `Sylius\Component\Promotion\Model\PromotionCouponInterface`:

     ```php
     public function isTrackUsage(): bool;
     public function setTrackUsage(bool $trackUsage): void;
     ```

   If you have custom classes implementing these interfaces, you must add these methods.
   The default value is `true`, preserving the previous behaviour.

2. The `isTrackUsage(): bool` method has been added to `Sylius\Component\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface`

   If you have a custom class implementing this interface, you must add this method.

3. The behaviour of the following eligibility checkers has changed — they now return `true` (eligible) when `trackUsage` is disabled, regardless of how many times the promotion or coupon has already been used

   - `Sylius\Component\Promotion\Checker\Eligibility\PromotionUsageLimitEligibilityChecker`
   - `Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponUsageLimitEligibilityChecker`

   This is consistent with the existing behaviour of `PromotionCouponPerCustomerUsageLimitEligibilityChecker` and prevents non-zero legacy `used` counters from blocking customers after `trackUsage` is turned off.

4. The following usage modifiers now skip promotions and coupons that have `trackUsage` disabled

   - `Sylius\Component\Core\Promotion\Modifier\OrderPromotionsUsageModifier`
   - `Sylius\Bundle\CoreBundle\Doctrine\ORM\Promotion\Modifier\AtomicOrderPromotionsUsageModifier`

   If you have decorated or extended these classes, verify that your implementation also respects the `isTrackUsage()` flag.

5. The `countByCustomerAndCoupon()` method on `Sylius\Component\Core\Repository\OrderRepositoryInterface` and its implementation in `Sylius\Bundle\CoreBundle\Doctrine\ORM\OrderRepository` has been deprecated and will be removed in Sylius 3.0.

   Use `countByCustomerAndCouponSince()` instead, passing `null` as the `$since` argument to replicate the previous behaviour:

   ```php
   // Before
   $repository->countByCustomerAndCoupon($customer, $coupon);

   // After
   $repository->countByCustomerAndCouponSince($customer, $coupon, null);
   ```

## Messenger

1. A new `Sylius\Bundle\CoreBundle\Command\Account\ResendVerificationEmail` message has been introduced. ([#19002](https://github.com/Sylius/Sylius/pull/19002))

   If you use an async transport, add the routing configuration:

   ```yaml
   framework:
       messenger:
           routing:
               'Sylius\Bundle\CoreBundle\Command\Account\ResendVerificationEmail': your_async_transport
   ```

## Shop

1. When an unverified account tries to log in with valid credentials on a channel that requires account verification, the login page now shows a one-click "resend verification email" action instead of a separate request form.

   - A new `resend_verification_email` hookable (priority `-100`) is added to the login page container hook `sylius_shop.account.login.content.login_container`. It renders a `POST` form (CSRF-protected) that submits to `sylius_shop_resend_verification_email`.
   - The `sylius_shop_resend_verification_email` route is now `POST`-only and handled by `ResendVerificationEmailController::resendAction()`. It re-sends the verification email to the last authenticated email (read from the session), then redirects back to the login page. There is no standalone resend page or form.

2. Shop themes can now ship their own assets, built by a dedicated Webpack Encore build and rendered automatically
   for the theme of the current channel.

   To enable it, add the themes config returned by `SyliusShop.getThemesWebpackConfig()` to your `webpack.config.js`:

   ```diff
    const adminConfig = SyliusAdmin.getWebpackConfig(path.resolve(__dirname));
    const shopConfig = SyliusShop.getWebpackConfig(path.resolve(__dirname));
   +const shopThemesConfig = SyliusShop.getThemesWebpackConfig(path.resolve(__dirname));

   -module.exports = [adminConfig, shopConfig];
   +module.exports = [adminConfig, shopConfig, shopThemesConfig].filter(Boolean);
   ```

   The method returns `null` when no theme defines assets, hence the `.filter(Boolean)`.

   Then create an `assets/shop/entrypoint.js` file next to the `composer.json` of your theme:

   ```
   themes/my-theme/
   ├── composer.json
   └── assets/shop/
       └── entrypoint.js
   ```

   - Themes are discovered in the `themes/` directory by default. Pass other directories (e.g. themes installed
     in `vendor/`) and the scan depth as the second and third arguments:
     `SyliusShop.getThemesWebpackConfig(rootDir, ['themes', 'vendor/acme/themes'], 1)`.
     Themes shipped with Sylius are always included. Theme names must be unique, the build fails otherwise.
   - Each theme becomes a Webpack entry named after the theme (`extra.sylius-theme.name` or `name` from its
     `composer.json`), built into `public/build/themes/shop/`.
   - The `shop.themes` build is registered in `webpack_encore.builds` and the Webpack Encore integration
     of SyliusThemeBundle (`sylius_theme.webpack_encore`) is enabled automatically.
   - New `theme_styles` and `theme_scripts` hookables (priority `-100`) are added to the `sylius_shop.base#stylesheets`
     and `sylius_shop.base#javascripts` hooks. They render the assets of the active theme using the
     `sylius_theme_encore_entry_link_tags()` and `sylius_theme_encore_entry_script_tags()` Twig functions
     of SyliusThemeBundle, and render nothing when there is no active theme or the theme has no assets built.

   Theme assets follow the theme hierarchy defined with `parents` (`extra.sylius-theme.parents` in `composer.json`):

   - A theme without its own `assets/shop/entrypoint.js` uses the assets of its closest parent that has them.
   - The `assets/shop/` directory of every theme is available under the `@sylius-theme/<theme name>` alias,
     so a child theme can extend the assets of its parent:

     ```js
     import '@sylius-theme/acme/parent-theme/entrypoint';
     import './styles/overrides.scss';
     ```

   Theme assets are loaded on top of the shop assets, so themes should not compile Bootstrap again.
   To use the shop variables and mixins without generating any CSS, import the theme stylesheet:

   ```scss
   @import "@sylius/shop-bundle/styles/theme";

   .my-component {
       color: $primary;

       @include media-breakpoint-up(md) {
           display: flex;
       }
   }
   ```

   Themes that need Stimulus controllers start their own Stimulus application in the entrypoint.
   Prefix controller identifiers with the theme name to avoid conflicts and export the application,
   so child themes can register their own controllers or replace the parent ones under the same identifier:

   ```js
   import { app } from '@sylius-theme/acme/parent-theme/entrypoint';
   import SliderController from './controllers/slider_controller';

   app.register('acme-slider', SliderController);
   ```

   Overriding the Stimulus controllers of the shop from a theme is not supported.

   If you already load your theme assets in a custom way (e.g. a separate build and your own hookable), remove that
   setup when switching to this mechanism, otherwise the assets will be loaded twice.

## Configuration

1. The default value of `sylius_core.order_by_identifier` has been changed from `true` to `false`. ([#18956](https://github.com/Sylius/Sylius/pull/18956))

   The `OrderByIdentifierSqlWalker` is no longer enabled by default.
   If your application relies on ordering by identifier, enable it explicitly in your configuration:

   ```yaml
   sylius_core:
       order_by_identifier: true
   ```

2. Configuration changes related to the broadened Doctrine support (see the *Dependencies* section). 
   These only matter once you opt into **DoctrineBundle 3** / **DBAL 4**:

   - The `auto_generate_proxy_classes: "%kernel.debug%"` option was removed from Sylius' Doctrine configuration 
     (it no longer exists in DoctrineBundle 3, and since PHP 8.4 Doctrine uses native lazy objects). If you are still 
     on DoctrineBundle 2 and rely on this behavior, set it explicitly in your own application configuration.

   - The ORM metadata/query/result cache configuration was switched from wrapped `Doctrine\Common\Cache` services 
     to **PSR-6 cache pools** (`type: pool`). This change lives in the application configuration (`config/packages/{prod,test}/doctrine.yaml`), 
     which is **not** updated automatically on existing installations, update those files in your project accordingly:

     ```diff
     doctrine:
         orm:
             entity_managers:
                 default:
                     metadata_cache_driver:
     -                    type: service
     -                    id: doctrine.system_cache_provider
     +                    type: pool
     +                    pool: doctrine.system_cache_pool
     ```

     As part of this switch, the `doctrine.result_cache_provider` and `doctrine.system_cache_provider` services 
     (defined in Sylius' application configuration, wrapping the PSR-6 pools via `Doctrine\Common\Cache\Psr6\DoctrineProvider`) 
     were **removed**. If you referenced them by id, use the cache pools directly (`doctrine.system_cache_pool`, 
     `doctrine.result_cache_pool`) with `type: pool` as shown above.

   - On **PostgreSQL**, Sylius now forces the `SEQUENCE` identity generation strategy 
     (`identity_generation_preferences` for `PostgreSQLPlatform`) to keep the database schema backward compatible 
     with existing installations.

3. The `_sylius: redirect:` block has been removed from the `sylius_shop_order_pay` route definition.

   Previously, `PayumPayResponseProvider` read the after-pay redirect route at runtime from the routing metadata:

   ```yaml
   # ShopBundle/Resources/config/routing/order.yml (removed)
   sylius_shop_order_pay:
       defaults:
           _sylius:
               redirect:
                   route: sylius_shop_order_after_pay
   ```

   The redirect route is now resolved from the `sylius_shop` bundle configuration at compile time.
   If you customized the after-pay redirect route for Payum, use the dedicated Payum configuration keys instead:

   ```yaml
   sylius_shop:
       order_pay:
           payum_after_pay_route: sylius_shop_order_after_pay
           payum_after_pay_route_parameters: []
   ```

   > **Note:** The `after_pay_route` and `after_pay_route_parameters` keys are reserved for the Payment Request flow
   > and their default parameters include Payment Request-specific values (e.g. `hash: paymentRequest.getHash()`).
   > Do not use them to configure the Payum after-pay redirect.

4. The `RequestConfiguration` type has been replaced by `Request` in all payment processing interfaces and their implementations.

   If you implemented or decorated any of the following interfaces, update your method signatures accordingly:

   - `Sylius\Bundle\CoreBundle\OrderPay\Provider\PayResponseProviderInterface`:
     ```diff
     -public function getResponse(RequestConfiguration $requestConfiguration, OrderInterface $order): Response;
     -public function supports(RequestConfiguration $requestConfiguration, OrderInterface $order): bool;
     +public function getResponse(Request $request, OrderInterface $order): Response;
     +public function supports(Request $request, OrderInterface $order): bool;
     ```

   - `Sylius\Bundle\CoreBundle\OrderPay\Provider\AfterPayResponseProviderInterface`:
     ```diff
     -public function getResponse(RequestConfiguration $requestConfiguration): Response;
     -public function supports(RequestConfiguration $requestConfiguration): bool;
     +public function getResponse(Request $request): Response;
     +public function supports(Request $request): bool;
     ```

   - `Sylius\Bundle\PaymentBundle\Provider\HttpResponseProviderInterface`:
     ```diff
     -public function supports(RequestConfiguration $requestConfiguration, PaymentRequestInterface $paymentRequest): bool;
     -public function getResponse(RequestConfiguration $requestConfiguration, PaymentRequestInterface $paymentRequest): Response;
     +public function supports(Request $request, PaymentRequestInterface $paymentRequest): bool;
     +public function getResponse(Request $request, PaymentRequestInterface $paymentRequest): Response;
     ```

   - `Sylius\Bundle\PaymentBundle\Processor\HttpResponseProcessorInterface`:
     ```diff
     -public function process(RequestConfiguration $requestConfiguration, PaymentRequestInterface $paymentRequest): ?Response;
     +public function process(Request $request, PaymentRequestInterface $paymentRequest): ?Response;
     ```

   - `Sylius\Bundle\CoreBundle\OrderPay\Handler\PaymentStateFlashHandlerInterface`:
     ```diff
     -public function handle(RequestConfiguration $requestConfiguration, string $state): void;
     +public function handle(Request $request, string $state): void;
     ```

5. `MetadataInterface` and `RequestConfigurationFactoryInterface` have been removed from the constructors of `OrderPayController` and `PaymentRequestPayAction`.

   If you extended or decorated either of these classes, update their constructors:

   - `Sylius\Bundle\CoreBundle\OrderPay\Controller\OrderPayController`:
     ```diff
     public function __construct(
         private OrderRepositoryInterface $orderRepository,
     -    private MetadataInterface $orderMetadata,
     -    private RequestConfigurationFactoryInterface $requestConfigurationFactory,
         private iterable $payResponseProviders,
         private iterable $afterPayResponseProviders,
     ) {}
     ```

   - `Sylius\Bundle\CoreBundle\OrderPay\Action\PaymentRequestPayAction`:
     ```diff
     public function __construct(
     -    private MetadataInterface $paymentRequestMetadata,
     -    private RequestConfigurationFactoryInterface $requestConfigurationFactory,
         private PaymentRequestRepositoryInterface $paymentRequestRepository,
         private HttpResponseProcessorInterface $httpResponseProcessor,
         private UrlProviderInterface $afterPayUrlProvider,
     ) {}
     ```
6. The payment encryption (`sylius_payment.encryption`) got two new options to harden decryption of gateway configs
   and payment requests. Both are opt-in and keep the previous behavior by default.

   - `strict_mode` (default `false`): when enabled, `Sylius\Component\Payment\Encryption\Encrypter::decrypt()` throws
     an `EncryptionException` for data that is not encrypted, instead of silently returning it unchanged.
     Additionally, `GatewayConfigEncrypter` and `PaymentRequestEncrypter` throw an `EncryptionException` when the
     gateway config, payload or response data is only partially encrypted. By default (non-strict) they keep the
     previous lenient behavior: partially encrypted data is still decrypted based on its first element.

     ```yaml
     sylius_payment:
         encryption:
             strict_mode: true
     ```

   - `allowed_classes` (default `true`): restricts which PHP classes may be instantiated while decrypting
     (the `allowed_classes` option of `unserialize()`). Use `true` to allow all classes (previous behavior),
     `false` to allow none, or a list of class-strings to allow only specific ones. If you store objects in a
     gateway config or payment request payload (for example a payment plugin deserializing SDK objects such as
     `Stripe\PaymentIntent`), add those classes to the list when narrowing it down.

     ```yaml
     sylius_payment:
         encryption:
             allowed_classes:
                 - 'Stripe\PaymentIntent'
     ```

   The related encrypters gained a matching constructor argument, defaulting to the previous behavior:

   ```diff
   -public function __construct(private readonly string $encryptionKeyPath)
   +public function __construct(private readonly string $encryptionKeyPath, private readonly bool $strictDecryption = false)
   ```

   ```diff
   -public function __construct(private EncrypterInterface $encrypter)
   +public function __construct(private EncrypterInterface $encrypter, private array|bool $allowedClasses = true, private bool $strictMode = false)
   ```

   Affected classes: `Sylius\Component\Payment\Encryption\Encrypter` (`$strictDecryption`),
   `Sylius\Component\Payment\Encryption\GatewayConfigEncrypter` and
   `Sylius\Component\Payment\Encryption\PaymentRequestEncrypter` (`$allowedClasses` and `$strictMode`).

## Grid providers are now configurable

As part of the ongoing modernization of the Grid component, Sylius now provides grid definitions in both **YAML** and **PHP**.

Moving grid configuration to PHP provides several benefits:

* Better IDE support, including autocompletion and static analysis.
* Improved maintainability for complex grid definitions.

PHP grid definitions are the recommended approach going forward and represent the direction of Sylius 3.0. To support a
smooth migration, Sylius continues to support legacy YAML-based grids and now allows you to choose which format is used 
for each grid.

### Migration strategy

During the migration period, grid definitions can be loaded from either:

* **YAML** (legacy format)
* **PHP** (recommended format)

You can configure the format globally:

```yaml
sylius_core:
    grid:
        use_legacy_config: true # Use YAML grid definitions globally (default: true)
```

Or override the format for individual grids:

```yaml
sylius_core:
    grid:
        grids:
            sylius_admin_product_variant:
                use_legacy_config: false # Use PHP configuration for this grid
```

This makes it possible to migrate grids incrementally rather than converting your entire application at once.

> **Important**
>
> A grid can only be loaded from a single source. YAML and PHP definitions for the same grid cannot be merged. When migrating a grid to PHP, you must recreate the complete grid definition in PHP, including any vendor configuration you want to preserve.

### Migration tooling

To simplify the conversion process, you can use the community-maintained Grid configuration converter:

* [Grid Config Converter](https://github.com/mamazu/grid-config-converter)

The converter can help bootstrap the migration from YAML to PHP and reduce the amount of manual work required.

### Customising a grid

A grid can only come from one source, so a YAML override of a Sylius grid stops being applied once that
grid is served from PHP. To customise a grid regardless of the format it is defined in, use a grid
mutator. It is applied whichever provider serves the grid.

### Learn more

For a complete overview of the Grid component, see the [Grid documentation](https://stack.sylius.com/grid/index):

* [Grid mutators](https://stack.sylius.com/grid/index/mutators)
* [Creating a grid in PHP](https://stack.sylius.com/grid/index/your_first_grid)

## Installer

1. The `sylius:install:setup` command now sets up a **country** and a **default zone** during installation, and
   optionally assigns the created zone as the default channel tax zone.

   Three new setup classes have been introduced:
   - `Sylius\Bundle\CoreBundle\Installer\Setup\CountrySetup` implementing `CountrySetupInterface`
   - `Sylius\Bundle\CoreBundle\Installer\Setup\ZoneSetup` implementing `ZoneSetupInterface`
   - `Sylius\Bundle\CoreBundle\Installer\Setup\ChannelDefaultTaxZoneSetup` implementing `ChannelDefaultTaxZoneSetupInterface`

   All three are registered as services and injected into `SetupCommand` as **optional** constructor arguments. If
   you have decorated or replaced `SetupCommand`, not passing them is deprecated and will be prohibited in
   Sylius 3.0:

   ```diff
    public function __construct(
        protected readonly EntityManagerInterface $entityManager,
        protected readonly CommandDirectoryChecker $commandDirectoryChecker,
        protected readonly CurrencySetupInterface $currencySetup,
        protected readonly LocaleSetupInterface $localeSetup,
        protected readonly ChannelSetupInterface $channelSetup,
        protected readonly FactoryInterface $adminUserFactory,
        protected readonly UserRepositoryInterface $adminUserRepository,
        protected readonly ValidatorInterface $validator,
   +    protected readonly ?CountrySetupInterface $countrySetup = null,
   +    protected readonly ?ZoneSetupInterface $zoneSetup = null,
   +    protected readonly ?ChannelDefaultTaxZoneSetupInterface $channelDefaultTaxZoneSetup = null,
    )
   ```

2. The `ChannelSetupInterface::setup()` method signature has been extended with an optional argument to receive the
   newly created country:

   ```diff
    public function setup(
        LocaleInterface $locale,
        CurrencyInterface $currency,
   +    ?CountryInterface $country = null,
    ): void;
   ```

   If you have a custom implementation of `ChannelSetupInterface`, update its `setup()` signature accordingly.

## Dependencies

1. The `behat/transliterator` package has been **deprecated** and will be removed in Sylius 3.0.

    Slug generation now **primarily** uses `symfony/string` (`Symfony\Component\String\Slugger\SluggerInterface`).
    When no `$slugger` is injected, the system falls back to `Behat\Transliterator\Transliterator`, but this fallback behavior is deprecated and will be removed in Sylius 3.0.

   The following classes have been updated — if you have extended or decorated them, update your constructor accordingly:

   - `Sylius\Component\Product\Generator\SlugGenerator`:

     ```diff
     -public function __construct()
     +public function __construct(private ?SluggerInterface $slugger)
     ```

     > **Deprecated:** Passing `null` as `$slugger` (or omitting it) is deprecated since Sylius 2.3.
     > When `null` is passed, the generator falls back to `Behat\Transliterator\Transliterator`.
     > Both the nullable argument and the `behat/transliterator` fallback will be removed in Sylius 3.0.

   - `Sylius\Component\Taxonomy\Generator\TaxonSlugGenerator`:

     ```diff
     -public function __construct()
     +public function __construct(private ?SluggerInterface $slugger)
     ```

     > **Deprecated:** Same as above.

   - `Sylius\Bundle\AdminBundle\Generator\TaxonSlugGenerator`:

     ```diff
      public function __construct(
          private BaseTaxonSlugGeneratorInterface $slugGenerator,
     +    private ?SluggerInterface $slugger,
      )
     ```

     > **Deprecated:** Same as above.

2. The `StringInflector::nameToSlug()` method has been **deprecated** and will be removed in Sylius 3.0.

3. The minimum required **PHP version** has been raised from `^8.2` to `^8.3`.

   Ensure your environment runs PHP 8.3 or higher before upgrading.

4. The `knplabs/gaufrette` and `knplabs/knp-gaufrette-bundle` packages have been removed.
   
   The Gaufrette integration has been unusable as a filesystem adapter.
   Since Sylius 2.0 the default filesystem adapter uses Flysystem instead. 

   If your application depends on the Gaufrette packages directly, require them explicitly in your `composer.json`.

5. The `symfony/proxy-manager-bridge` and `friendsofphp/proxy-manager-lts` packages have been removed.

   They are no longer needed, lazy services now rely on PHP's native lazy proxies provided by
   `symfony/var-exporter` (the default since Symfony 6.4). No change is required in your application.

   If your application depends on these packages directly, require them explicitly in your `composer.json`.

6. The supported Doctrine version ranges have been **broadened** to allow the newer stack
   (`doctrine/doctrine-bundle` `^2.13 || ^3.0`, `doctrine/dbal` `^3.9 || ^4.0`,
   `doctrine/persistence` `^3.3 || ^4.0`, `doctrine/data-fixtures` `^1.7 || ^2.2`).

   DBAL 4 removes the built-in `object` and `array` column types. Since Sylius maps two fields 
   as `type="object"` (`PaymentSecurityToken.details` and `PaymentRequest.payload`), it registers
   a custom `Sylius\Bundle\PaymentBundle\Doctrine\DBAL\Type\ObjectType` to keep them working.

7. The `spotlight.js` package has been replaced with `viewerjs` for the product image gallery/lightbox
   in both `AdminBundle` and `ShopBundle`, as `spotlight.js` is no longer maintained.

   - `AdminBundle/package.json` and `ShopBundle/package.json`: the `spotlight.js` dependency was removed
     and `viewerjs` (`^1.11.8`) was added instead.
   - `AdminBundle/Resources/assets/scripts/spotlight.js` was renamed to `scripts/gallery.js`.
   - `ShopBundle/Resources/assets/scripts/spotlight.js` was removed; gallery initialization now happens
     directly inside the `product-show-images` Stimulus controller (`ProductShowImagesController.js`).

   The `.spotlight-group` container and `a.spotlight` anchor markup conventions used across the Admin and
   Shop templates are unchanged, so **no template modifications are required** if you only rely on the
   default product gallery.

   If you customized the gallery by targeting `spotlight.js`-specific CSS classes, JS options, or its
   global `Spotlight` API, you will need to migrate that customization to the equivalent
   [viewerjs options](https://fengyuanchen.github.io/viewerjs/).

8. The supported **Symfony UX** version ranges have been **broadened** to `^2.36 || ^3.0`
   (`symfony/stimulus-bundle`, `symfony/ux-autocomplete`, `symfony/ux-icons`,
   `symfony/ux-live-component`, `symfony/ux-twig-component`).

   Symfony UX 3 requires PHP `>= 8.4` and Symfony `^7.4 || ^8.0`, so applications running PHP 8.3 or
   Symfony 6.4 stay on the 2.x branch automatically. Nothing needs to be done to remain on UX 2.

   If your application resolves to UX 3, follow
   [UPGRADE-3.0.md](https://github.com/symfony/ux/blob/3.x/UPGRADE-3.0.md) from Symfony UX, and review
   the per-package changelogs for the behavioural changes introduced in 3.5
   ([TwigComponent](https://github.com/symfony/ux/blob/3.x/src/TwigComponent/CHANGELOG.md),
   [Icons](https://github.com/symfony/ux/blob/3.x/src/Icons/CHANGELOG.md)) — attribute and SVG rendering
   changed, so assertions on rendered component or icon markup may need to be re-generated.

   Sylius itself requires no changes: all its Twig components are registered with explicit names, and it
   uses none of the APIs removed in UX 3.

   One thing is worth calling out because Symfony UX assumes the Flex recipe has already been applied:
   `twig_component.defaults` and `twig_component.anonymous_template_directory` are **required** in UX 3,
   and without them the container fails to compile. Applications created from Sylius-Standard already
   have `config/packages/twig_component.yaml`; if yours does not, add it.

   > **Note:** that file is valid on UX 2 as well, but it is not a no-op there. On UX 2, leaving
   > `anonymous_template_directory` unset keeps the pre-2.13 resolution rules, which also look for
   > `<path>.html.twig` outside the `components/` directory. Setting it switches to the newer rules
   > and drops that looser fallback.

9. The `@symfony/webpack-encore` package has been upgraded from `^5.0.1` to `^6.0.0`,
   and `webpack-cli` from `^5.1.4` to `^6.0.0` in the `@sylius-ui/admin` and `@sylius-ui/shop` packages.
   No changes in `webpack.config.js` are required.

   1. Use Node.js `^22.13.0 || >=24.0`.

   2. Update `@symfony/webpack-encore` in your application's `package.json`:

      ```diff
      -    "@symfony/webpack-encore": "^5.0.1",
      +    "@symfony/webpack-encore": "^6.0.0",
      ```

      If your `package.json` also lists `webpack-cli`, update it to `^6.0.0`.

   3. Reinstall the packages:

      ```bash
      yarn install --force
      ```

      With npm, run `npm install` instead.

   For other changes, see the [Webpack Encore 6.0.0 release notes](https://github.com/symfony/webpack-encore/releases/tag/v6.0.0).

10. The `@babel/plugin-proposal-object-rest-spread` package has been replaced with
   `@babel/plugin-transform-object-rest-spread` in the `@sylius-ui/admin` and `@sylius-ui/shop` packages.
   Update your `.babelrc`:

   ```diff
    "plugins": [
   -    ["@babel/plugin-proposal-object-rest-spread", {
   +    ["@babel/plugin-transform-object-rest-spread", {
            "useBuiltIns": true
        }]
    ]
   ```

## Validation

1. Passing an array of options to configure a Sylius validation constraint is **deprecated** since Sylius 2.3
   and will be removed in Sylius 3.0. Use named arguments instead.

   All Sylius validation constraints now declare explicit constructors with named arguments
   (marked with `#[HasNamedArguments]`). The legacy array syntax keeps working, it only triggers deprecation.

   Configuring constraints via **XML / YAML / PHP attributes is not affected** and requires no changes; the validator
   loaders pass the options as named arguments automatically. Only **direct instantiation in PHP** should be migrated:

   ```diff
   -new ProvinceAddressConstraint(['message' => 'My custom message'])
   +new ProvinceAddressConstraint(message: 'My custom message')
   ```

2. Several constraint message options have been renamed to follow the consistent `*Message` convention. The old option
   names and public properties are **deprecated** since Sylius 2.3 and will be removed in Sylius 3.0. Both keep working
   and stay in sync in the meantime; switch to the new `*Message` name:

   | Constraint | Old | New |
   |------------|-----|-----|
   | `ApiBundle\...\ChosenPaymentMethodEligibility` | `notAvailable`, `notExist`, `paymentNotFound` | `notAvailableMessage`, `notExistMessage`, `paymentNotFoundMessage` |
   | `ApiBundle\...\ChosenPaymentRequestActionEligibility` | `notAvailable`, `notExist` | `notAvailableMessage`, `notExistMessage` |
   | `ApiBundle\...\AddingEligibleProductVariantToCart` | `productVariantNotSufficient` | `productVariantNotSufficientMessage` |
   | `ApiBundle\...\ChangedItemQuantityInCart` | `productVariantNotLongerAvailable`, `productVariantNotSufficient` | `productVariantNotLongerAvailableMessage`, `productVariantNotSufficientMessage` |
   | `PromotionBundle\...\PromotionRuleType`, `PromotionActionType`, `CatalogPromotionActionType`, `CatalogPromotionScopeType` | `invalidType` | `invalidTypeMessage` |
   | `PaymentBundle\...\GatewayFactoryExists` | `invalidGatewayFactory` | `invalidGatewayFactoryMessage` |
   | `ShippingBundle\...\ShippingMethodCalculatorExists` | `invalidShippingCalculator` | `invalidShippingCalculatorMessage` |
   | `ShippingBundle\...\ShippingMethodRule` | `invalidType` | `invalidTypeMessage` |

3. Two new class-level constraints have been added to `Sylius\Component\Core\Model\AdminUser` (validation group `sylius`),
   see the [Admin users](#admin-users) section for details:

   - `Sylius\Bundle\CoreBundle\Validator\Constraints\AtLeastOneAccessLevel`
   - `Sylius\Bundle\CoreBundle\Validator\Constraints\CannotRevokeOwnAdministrationAccess`

## Admin

1. `Sylius\Bundle\AdminBundle\Menu\MainMenuBuilder` has been **deprecated** since Sylius 2.3 and will be removed in Sylius 3.0. ([#19192](https://github.com/Sylius/Sylius/pull/19192))

   It has been replaced by `Sylius\Bundle\AdminBundle\Menu\CompositeMenuBuilder`, which builds the admin main menu by
   iterating over a tagged collection of providers instead of hardcoding every submenu in a single class.

   This change is **not** a BC break: the `sylius_admin.menu_builder.main` service id and its class
   (`MainMenuBuilder`) remain the same in 2.3. `MainMenuBuilder`'s first constructor argument now accepts either a
   KnpMenu `FactoryInterface` (the pre-2.3 behaviour, kept for BC) or a new
   `Sylius\Bundle\AdminBundle\Menu\MenuBuilderInterface` (the new behaviour, used internally by core), and
   `$eventDispatcher` / `$router` became optional:

   ```diff
   -private FactoryInterface $factory,
   -private EventDispatcherInterface $eventDispatcher,
   -private RouterInterface $router,
   +private FactoryInterface|MenuBuilderInterface $factory,
   +private ?EventDispatcherInterface $eventDispatcher = null,
   +private ?RouterInterface $router = null,
   ```

   When a `MenuBuilderInterface` is passed, `createMenu()` simply delegates to it. Passing a `FactoryInterface`
   directly, as before 2.3, keeps working exactly as before, but is now deprecated and triggers a deprecation
   notice; support for it will be removed in Sylius 3.0, at which point `MainMenuBuilder` will be dropped entirely
   and `sylius_admin.menu_builder.main` will point directly to `CompositeMenuBuilder`.

   Internally, the `sylius_admin.menu_builder.main` service definition now wraps a new
   `sylius_admin.menu_builder.main.composite` service (the `CompositeMenuBuilder`):

   ```diff
   +->set('sylius_admin.menu_builder.main.composite', CompositeMenuBuilder::class)
   +    ->args([
   +        service('knp_menu.factory'),
   +        tagged_iterator('sylius_admin.main_menu_provider'),
   +    ])
   +;
   +
    ->set('sylius_admin.menu_builder.main', MainMenuBuilder::class)
        ->args([
   -        service('knp_menu.factory'),
   -        service('event_dispatcher'),
   -        service('router'),
   +        service('sylius_admin.menu_builder.main.composite'),
        ])
        ->tag('knp_menu.menu_builder', ['method' => 'createMenu', 'alias' => 'sylius_admin.main'])
   ```

   A new `Sylius\Bundle\AdminBundle\Menu\Provider\MenuProviderInterface` has been introduced:

   ```php
   interface MenuProviderInterface
   {
       public function __invoke(ItemInterface $menu): void;
   }
   ```

   Each former `MainMenuBuilder::add*SubMenu()` method is now its own provider class, tagged with
   `sylius_admin.main_menu_provider` and a `priority` controlling render order (higher priority renders first):

   | Provider | Service id | Priority |
   |---|---|---|
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\DashboardMenuProvider` | `sylius_admin.menu_builder.provider.main.dashboard` | `-100` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\CatalogMenuProvider` | `sylius_admin.menu_builder.provider.main.catalog` | `-200` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\SalesMenuProvider` | `sylius_admin.menu_builder.provider.main.sales` | `-300` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\CustomersMenuProvider` | `sylius_admin.menu_builder.provider.main.customers` | `-400` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\MarketingMenuProvider` | `sylius_admin.menu_builder.provider.main.marketing` | `-500` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\ConfigurationMenuProvider` | `sylius_admin.menu_builder.provider.main.configuration` | `-600` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\OfficialSupportMenuProvider` | `sylius_admin.menu_builder.provider.main.official_support` | `-700` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\AdministrationMenuProvider` | `sylius_admin.menu_builder.provider.main.administration` | `-800` |
   | `Sylius\Bundle\AdminBundle\Menu\Provider\Main\EventMenuProvider` | `sylius_admin.menu_builder.main.event` | `-9999` |

   The `sylius.menu.admin.main` event is still dispatched with the same name and payload, now by `EventMenuProvider`
   (registered last, at priority `-9999`), so listeners that only hook into this event require **no changes**.

   If you have decorated or extended `MainMenuBuilder` directly, it keeps working (with a deprecation notice), but
   you should migrate to implementing a custom `MenuProviderInterface` and tagging it with
   `sylius_admin.main_menu_provider` (with an appropriate priority) before Sylius 3.0, instead of extending the
   builder itself.

## Admin users

1. Admin users have two independent **access levels**, both backed by roles:

   | Access level           | Role                          |
   |------------------------|-------------------------------|
   | Administration access  | `ROLE_ADMINISTRATION_ACCESS`  |
   | API access             | `ROLE_API_ACCESS`             |

   The `ROLE_API_ACCESS` role is available as `Sylius\Component\Core\Model\AdminUserInterface::API_ACCESS_ROLE`.

2. The following methods have been added to `Sylius\Component\Core\Model\AdminUserInterface`:

   ```php
   public function hasAdministrationAccess(): bool;
   public function setAdministrationAccess(bool $administrationAccess): void;
   public function hasApiAccess(): bool;
   public function setApiAccess(bool $apiAccess): void;
   ```

   If you have custom classes implementing this interface, you must add these methods. In
   `Sylius\Component\Core\Model\AdminUser` they are implemented on top of the roles listed above.

3. A new class-level constraint, `Sylius\Bundle\CoreBundle\Validator\Constraints\AtLeastOneAccessLevel`, has been added to
   `Sylius\Component\Core\Model\AdminUser`. It requires every admin user to hold at least one of the
   `ROLE_ADMINISTRATION_ACCESS` or `ROLE_API_ACCESS` roles.

   If your installation has existing admin users with neither role assigned, saving/updating them (via the admin panel,
   the API, or the `sylius:admin-user:create` command) will now fail validation until one of the two access levels is
   granted.

4. A new class-level constraint, `Sylius\Bundle\CoreBundle\Validator\Constraints\CannotRevokeOwnAdministrationAccess`,
   has been added to `Sylius\Component\Core\Model\AdminUser`. It prevents an admin user that has been granted
   administration access from revoking it on their own account, so that access to the admin panel cannot be lost
   permanently.

   It is validated by the `sylius.validator.cannot_revoke_own_administration_access` service, which relies on
   `security.token_storage` and `security.authorization_checker`. Admin users authenticated without administration
   access (for example API-only ones) are not affected, and neither are admin users edited by somebody else.

5. The `Sylius\Bundle\AdminBundle\Command\CreateAdminUser` command has been extended with two optional constructor
   arguments:

   ```diff
    public function __construct(
        private string $email,
        private string $username,
        private ?string $firstName,
        private ?string $lastName,
        private string $plainPassword,
        private string $localeCode,
        private bool $enabled,
   +    private bool $administrationAccess = true,
   +    private bool $apiAccess = false,
    )
   ```

   Their values are exposed by the new `hasAdministrationAccess()` and `hasApiAccess()` methods and are turned into
   roles by `Sylius\Bundle\AdminBundle\CommandHandler\CreateAdminUserHandler`. The defaults keep the previous
   behaviour, so dispatching the command without them creates an admin user with administration access only.

   The interactive `sylius:admin-user:create` command now additionally asks for the access levels (multiselect,
   administration access preselected) and shows them in the summary table.

6. The `sylius_admin_user` form type (`Sylius\Bundle\CoreBundle\Form\Type\User\AdminUserType`) has two new checkbox
   fields, `administrationAccess` and `apiAccess`, rendered by the `access_levels` form section. If you have overridden
   the admin user form template, add them to your own layout.

## Payment

1. The **Payment Request** feature is no longer **experimental**.

   The `@experimental` annotation has now been removed from all classes, interfaces, traits and attributes belonging
   to this feature across `Sylius\Component\Payment`, `Sylius\Bundle\PaymentBundle`, `Sylius\Bundle\PayumBundle`,
   the order pay flow in `Sylius\Bundle\CoreBundle\OrderPay` and `Sylius\Bundle\PayumBundle\OrderPay`, and the
   Payment Request layer in `Sylius\Bundle\ApiBundle`. These classes are now covered by the Sylius Backward
   Compatibility policy.

2. A new `countByGatewayFactoryName(string $factoryName): int` method has been added to
   `Sylius\Component\Payment\Repository\PaymentMethodRepositoryInterface` and implemented in
   `Sylius\Bundle\PaymentBundle\Doctrine\ORM\PaymentMethodRepository`.

   ```php
   public function countByGatewayFactoryName(string $factoryName): int;
   ```

   If you have a custom class implementing this interface without extending
   `Sylius\Bundle\PaymentBundle\Doctrine\ORM\PaymentMethodRepository`, you must add this method.

3. The admin payment method grid (`sylius_admin_payment_method`) has been redesigned. It is now defined in both
   `Sylius\Bundle\AdminBundle\Grid\PaymentMethodGrid` and
   `@SyliusAdminBundle/Resources/config/grids/payment_method.yml`, which are kept in sync.

   The following changes were applied to the grid fields:

   - the `code`, `gateway` and `enabled` columns have been **disabled** (`enabled: false`);
   - the `name` column now uses the `path: "."` option and a dedicated template
     `@SyliusAdmin/payment_method/grid/field/name.html.twig`, which renders the payment method together with its
     gateway logo, code, gateway and enabled status;
   - its label changed from `sylius.ui.name` to `sylius.ui.payment_method`.

   If you relied on the `code`, `gateway` or `enabled` columns being present (for example in templates, integrations
   or tests that read those columns), or if you overrode the `name` column, adjust your customization accordingly.

## Order

1. A new `getOrderAndItemPromotionTotal(): int` method has been added to
   `Sylius\Component\Core\Model\OrderInterface` and implemented in `Sylius\Component\Core\Model\Order`.

   ```php
   public function getOrderAndItemPromotionTotal(): int;
   ```

   If you have custom classes implementing this interface without extending `Sylius\Component\Core\Model\Order`,
   you must add this method.

   `getOrderPromotionTotal()` sums `ORDER_UNIT_PROMOTION_ADJUSTMENT`, `ORDER_ITEM_PROMOTION_ADJUSTMENT` and
   `ORDER_PROMOTION_ADJUSTMENT` together. The unit-level adjustment is already netted into each item's subtotal
   (`OrderItem::getSubtotal()`), which is what the "Items total" row of the cart summary displays. Showing it again
   in the "Discount" row subtracted it twice, so `Items total + Discount + shipping + tax` did not add up to the
   actual order total and the discount shown to the customer was larger than the one really applied.

   `getOrderAndItemPromotionTotal()` sums only `ORDER_ITEM_PROMOTION_ADJUSTMENT` and `ORDER_PROMOTION_ADJUSTMENT`,
   so it can safely be displayed next to "Items total".

2. The shop cart summary and checkout summary now use `getOrderAndItemPromotionTotal()` instead of
   `getOrderPromotionTotal()`:

   - `@SyliusShop/cart/index/content/form/sections/general/summary/discount.html.twig`
   - `@SyliusShop/checkout/common/sidebar/summary/total/promotion_total.html.twig`

   If you have custom templates, reports or integrations that display a promotion total next to
   `getItemsSubtotal()`/`getSubtotal()`, switch them to `getOrderAndItemPromotionTotal()` to avoid the same
   double-counting. `getOrderPromotionTotal()` is unchanged and still returns the promotion's full effect.

3. A new `preloadAdjustments(array $orderItemUnits): void` method has been added to
   `Sylius\Component\Core\Repository\OrderItemUnitRepositoryInterface` and implemented in
   `Sylius\Bundle\CoreBundle\Doctrine\ORM\OrderItemUnitRepository`.

   ```php
   public function preloadAdjustments(array $orderItemUnits): void;
   ```

   If you have a custom class implementing this interface without extending the default repository, you must
   add this method (it may be a no-op if your persistence layer does not lazy-load associations).

   A new order processor, `sylius.order_processing.order_item_unit_adjustments_preloader`
   (`Sylius\Component\Core\OrderProcessing\OrderItemUnitAdjustmentsPreloader`, priority 70), calls it at the start
   of every order recalculation, before `sylius.order_processing.order_adjustments_clearer` (priority 60) or any
   other processor touches order item unit adjustments.

   Previously, the first access to each unit's `adjustments` collection - e.g. while clearing or recalculating
   adjustments recursively per unit - triggered its own lazy-load query, one `SELECT` per unit. For an order item
   held at a large quantity, this alone could add one query per unit to every recalculation (changing the
   shipping address, applying a coupon, ...), regardless of how many adjustments actually existed. The new
   processor loads every unit's adjustments in a single query up front, so that per-unit `SELECT` no longer
   happens.

   If you have decorated or replaced `sylius.order_processing.order_adjustments_clearer`,
   `sylius.order_processing.order_taxes_processor`, or another processor that iterates over order item units'
   adjustments, no changes are required - the preloading is transparent as long as the same `EntityManager`
   instance is used within the request.

## Promotion

1. New **opt-in per-channel** promotion rule and action types have been added. They let a single
   promotion rule/action hold independent configuration per channel, with the `configuration` array
   keyed by channel code (e.g. `['WEB_US' => ['count' => 2], 'WEB_GB' => ['count' => 5]]`):

   - Rules: `cart_quantity_per_channel`, `customer_group_per_channel`, `nth_order_per_channel`,
     `shipping_country_per_channel`, `has_taxon_per_channel`, `contains_product_per_channel`.
   - Actions: `order_percentage_discount_per_channel`, `shipping_percentage_discount_per_channel`.

   These are **additional** types registered alongside the existing plain ones. Existing promotions
   and the plain rule/action types are unchanged, and **no core service is replaced**, so the change
   is fully backward compatible and requires no action.

   Implementation: two generic decorators in `Sylius\Component\Core\Promotion` unwrap the current
   channel's configuration slice and delegate to the standard checker/command:

   - `Sylius\Component\Core\Promotion\Checker\Rule\PerChannelRuleChecker`
   - `Sylius\Component\Core\Promotion\Action\PerChannelPromotionActionCommand`

   The admin forms use new `ChannelBased*ConfigurationType` form types built on top of
   `Sylius\Bundle\CoreBundle\Form\Type\ChannelCollectionType`.

## Shop

1. The return type of `Sylius\Bundle\ShopBundle\Twig\Component\Product\AddToCartFormComponent::addToCart()` has been
   widened from `RedirectResponse` to `?Response`:

   ```diff
   -    ): RedirectResponse {
   +    ): ?Response {
   ```

   This allows overriding the live action with a custom response handling, e.g. returning `null` to skip the redirect
   and let the component re-render in place (adding to cart without a page reload). The default behavior is unchanged,
   a `RedirectResponse` is still returned.

   Existing subclasses overriding this method with the `RedirectResponse` return type remain valid thanks to
   return type covariance and require no changes.

## New Features

1. New post-flush cart events have been added to `Sylius\Component\Order\SyliusCartEvents`.

   The following events are now dispatched **after** `$manager->flush()`, allowing listeners to react once the cart has been safely persisted to the database:

   | New constant | Event name |
   |---|---|
   | `SyliusCartEvents::CART_ITEM_POST_ADD` | `sylius.cart_item_post_add` |
   | `SyliusCartEvents::CART_ITEM_POST_REMOVE` | `sylius.cart_item_post_remove` |
   | `SyliusCartEvents::CART_POST_CHANGE` | `sylius.cart_post_change` |
   | `SyliusCartEvents::CART_POST_CLEAR` | `sylius.cart_post_clear` |

   > **Note:** because these events are dispatched after the flush, their subjects no longer carry the full picture,
   > so the missing data is passed as event arguments:
   >
   > | Event | Why | Argument |
   > |---|---|---|
   > | `CART_ITEM_POST_REMOVE` | `CART_ITEM_REMOVE` triggers `OrderModifier::removeFromOrder()`, which calls `$orderItem->setOrder(null)`, so `$orderItem->getOrder()` returns `null` | `$event->getArgument('cart')` |
   > | `CART_POST_CLEAR` | Doctrine resets the identifier of a removed entity on flush, so `$cart->getId()` returns `null` | `$event->getArgument('cartId')` |

   Example usage — sending a cart to an external service only after it is stored:

   ```php
   use Sylius\Component\Order\SyliusCartEvents;
   use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
   use Symfony\Component\EventDispatcher\GenericEvent;

   #[AsEventListener(event: SyliusCartEvents::CART_ITEM_POST_ADD)]
   final class SendCartToMarketingAutomationListener
   {
       public function __invoke(GenericEvent $event): void
       {
           // Cart is already persisted — safe to send to external service.
       }
   }
   ```

   The existing pre-flush events (`CART_ITEM_ADD`, `CART_ITEM_REMOVE`, `CART_CHANGE`, `CART_CLEAR`) remain unchanged.

## Deprecations

1. Not passing `ComparisonOperatorMatcherInterface` to the following classes is deprecated since Sylius 2.3 and will no longer be supported in Sylius 3.0:

    - `Sylius\Bundle\PromotionBundle\Form\Type\Rule\CartQuantityConfigurationType`
    - `Sylius\Bundle\PromotionBundle\Form\Type\Rule\ItemTotalConfigurationType`
    - `Sylius\Component\Core\Promotion\Checker\Rule\CartQuantityRuleChecker`
    - `Sylius\Component\Core\Promotion\Checker\Rule\ItemTotalRuleChecker`

   Pass a `ComparisonOperatorMatcherInterface` when instantiating these classes directly. Symfony services are already configured to inject it.

2. The optional `$comparisonOperator` arguments have been added to `PromotionRuleFactory::createCartQuantity()` and `PromotionRuleFactory::createItemTotal()` without changing `PromotionRuleFactoryInterface` to preserve backward compatibility. They will be added to the interface in Sylius 3.0.

3. Not passing a `Symfony\Contracts\Translation\TranslatorInterface` to `Sylius\Component\User\Security\Checker\EnabledUserChecker` is deprecated since Sylius 2.3 and will be required in Sylius 3.0.

   ```diff
   -public function __construct()
   +public function __construct(private readonly ?TranslatorInterface $translator = null)
   ```

   > **Deprecated:** When a translator is provided, the "account is disabled" message shown during authentication uses the new `sylius.user.account_disabled` translation key (`validators` domain).
   > Without it, the checker falls back to the original `DisabledException('User account is disabled.')` behavior.

4. Passing a `Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface` directly to the following catalog-facing classes is deprecated since Sylius 2.3.
   Implement `Sylius\Component\Core\Calculator\CatalogPricesCalculatorInterface` instead, which extends `ProductVariantPricesCalculatorInterface` with no additional methods.
   It will be required in Sylius 3.0.

   Affected classes:
   - `Sylius\Bundle\CoreBundle\Twig\PriceExtension`
   - `Sylius\Bundle\ApiBundle\Serializer\Normalizer\ProductVariantNormalizer`
   - `Sylius\Bundle\ShopBundle\Twig\Component\Product\PriceComponent`
   - `Sylius\Bundle\ShopBundle\Twig\Component\Product\CardComponent`
   - `Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantPriceMapProvider`
   - `Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantOriginalPriceMapProvider`
   - `Sylius\Component\Core\Provider\ProductVariantMap\ProductVariantLowestPriceMapProvider`

   If you have a custom calculator used for catalog display, make it implement `CatalogPricesCalculatorInterface`:

   ```php
   use Sylius\Component\Core\Calculator\CatalogPricesCalculatorInterface;

   final class MyCustomCatalogPriceCalculator implements CatalogPricesCalculatorInterface
   {
       // ...
   }
   ```

   This allows you to decorate catalog display pricing independently from cart/order pricing
   (`sylius.order_processing.order_prices_recalculator`, `sylius.filter.promotion.price_range`),
   which remain on `ProductVariantPricesCalculatorInterface`.

2. The add to cart logic has been extracted from `Sylius\Bundle\ShopBundle\Twig\Component\Product\AddToCartFormComponent`
   into a new `Sylius\Bundle\OrderBundle\Adder\CartItemAdder` service (`sylius.adder.cart_item`):

   ```php
   interface CartItemAdderInterface
   {
       public function add(AddToCartCommandInterface $addToCartCommand): void;
   }
   ```

   The service dispatches the `SyliusCartEvents::CART_ITEM_ADD` event (which performs the actual cart modification),
   persists and flushes the cart, and then dispatches `SyliusCartEvents::CART_ITEM_POST_ADD`. Use it in custom add to
   cart components or controllers instead of duplicating this logic.

   Not passing a `Sylius\Bundle\OrderBundle\Adder\CartItemAdderInterface` instance as the last constructor argument of
   `AddToCartFormComponent` is deprecated since Sylius 2.3 and will be required in Sylius 3.0:

   ```diff
    public function __construct(
        // ...
        ProductRepositoryInterface $productRepository,
        ProductVariantRepositoryInterface $productVariantRepository,
   +    protected readonly ?CartItemAdderInterface $cartItemAdder = null,
    ) {
   ```

6. Installing the `@sylius-ui/admin` and `@sylius-ui/shop` packages from the bundle root directories is deprecated since Sylius 2.3
   and will no longer be supported in Sylius 3.0. Both packages now live in the `Resources/npm/` directory of their bundles.

   Yarn 1 copies the whole directory of a `file:` dependency and ignores the `files` field, so installing the packages from
   the bundle root put all PHP classes of `AdminBundle` and `ShopBundle` into `node_modules/`, where IDEs indexed them as duplicates.
   The new directories contain only JavaScript.

   Update the paths in your `package.json`:

   ```diff
    "dependencies": {
   -    "@sylius-ui/admin": "file:vendor/sylius/sylius/src/Sylius/Bundle/AdminBundle",
   -    "@sylius-ui/shop": "file:vendor/sylius/sylius/src/Sylius/Bundle/ShopBundle",
   +    "@sylius-ui/admin": "file:vendor/sylius/sylius/src/Sylius/Bundle/AdminBundle/Resources/npm",
   +    "@sylius-ui/shop": "file:vendor/sylius/sylius/src/Sylius/Bundle/ShopBundle/Resources/npm",
    }
   ```

   If you require the split packages (`sylius/admin-bundle`, `sylius/shop-bundle`), use
   `vendor/sylius/admin-bundle/Resources/npm` and `vendor/sylius/shop-bundle/Resources/npm` instead.

   Then reinstall the packages:

   ```bash
   yarn install --force
   ```

   With npm, run `npm install` instead.

   The package names and the `getWebpackConfig()` / `getBaseWebpackConfig()` API are unchanged, so no changes in `webpack.config.js` are required.
   The old locations still work, but emit a deprecation warning during the build.
