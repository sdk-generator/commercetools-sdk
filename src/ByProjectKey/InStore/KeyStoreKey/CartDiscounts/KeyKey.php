<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\CartDiscounts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/cart-discounts/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.cart-discounts.key={key}] */
    /**
     * Delete CartDiscount in Store by Key
     *
     * To delete a CartDiscount, specify the `manage_cart_discounts:{projectKey}:{storeKey}` scope for all Stores associated with the CartDiscount.
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/cart-discounts/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.cart-discounts.key={key}] */
    /**
     * Get CartDiscount in Store by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/cart-discounts/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.cart-discounts.key={key}] */
    /**
     * Check if CartDiscount exists in Store by Key
     *
     * Checks if a CartDiscount exists with the provided `key`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/cart-discounts/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.cart-discounts.key={key}] */
    /**
     * Update CartDiscount in Store by Key
     *
     * To update a CartDiscount, you must have permissions for all Stores the CartDiscount is associated with, except when [removing a Store](ctp:api:type:CartDiscountRemoveStoreAction).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey::class)->post($identifier, $body, $query);
    }
}
