# UPGRADE FROM `2.3` TO `2.4`

## Admin theme switcher

The theme switcher now offers light, dark and auto modes. No action is needed unless you have overridden
`@SyliusAdmin/shared/crud/common/navbar/items/theme_switcher.html.twig` or
`@SyliusAdmin/shared/layout/base/theme.html.twig`. In that case, align your templates with the new ones.

## Catalog promotion discount on the admin order page

The order items table of the order page in the administration panel now shows the discount of a catalog promotion.
For an item bought with a catalog promotion applied:

- the **Unit price** column shows the original unit price (`OrderItem::getOriginalUnitPrice()`) instead of the
  already discounted unit price,
- the **Unit discount** column includes the catalog promotion discount (the original unit price minus the unit price)
  in addition to the cart promotion discount.

The other columns and the totals are unchanged. Items without a catalog promotion, and items without an original unit
price, are shown as before. As in the shop, a manually set original price of a product variant is also shown as a
discount.

If you have overridden the `@SyliusAdmin/order/show/content/sections/items/body/unit_price.html.twig` or
`@SyliusAdmin/order/show/content/sections/items/body/unit_discount.html.twig` templates, apply the same change to them
to show the catalog promotion discount. If you have tests that check these columns for orders with catalog promotions,
update the expected values.
