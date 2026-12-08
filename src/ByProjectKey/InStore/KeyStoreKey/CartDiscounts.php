<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class CartDiscounts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/cart-discounts [operationId: get.by.projectKey.in-store.key={storeKey}.cart-discounts] */
    /**
     * Query CartDiscounts in Store
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\DiscountPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/cart-discounts [operationId: head.by.projectKey.in-store.key={storeKey}.cart-discounts] */
    /**
     * Check if CartDiscount exists in Store by Query Predicate
     *
     * Checks if one or more CartDiscounts exist for the provided query predicate. Returns a `200` status if any CartDiscounts match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/cart-discounts [operationId: post.by.projectKey.in-store.key={storeKey}.cart-discounts] */
    /**
     * Create CartDiscount in Store
     *
     * When using the endpoint, the Store specified in the path and the Stores specified in the payload's `stores` field are added to the CartDiscount.
     *
     * Creating a Cart Discount produces the [CartDiscountCreated](ctp:api:type:CartDiscountCreatedMessage) Message.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/cart-discounts/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.cart-discounts.by.ID] */
    /**
     * Delete CartDiscount in Store by ID
     *
     * To delete a CartDiscount, specify the `manage_cart_discounts:{projectKey}:{storeKey}` scope for all Stores associated with the CartDiscount.
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/cart-discounts/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.cart-discounts.by.ID] */
    /**
     * Get CartDiscount in Store by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/cart-discounts/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.cart-discounts.by.ID] */
    /**
     * Check if CartDiscount exists in Store by ID
     *
     * Checks if a CartDiscount exists with the provided `id`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/cart-discounts/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.cart-discounts.by.ID] */
    /**
     * Update CartDiscount in Store by ID
     *
     * To update a CartDiscount, you must have permissions for all Stores the CartDiscount is associated with, except when [removing a Store](ctp:api:type:CartDiscountRemoveStoreAction).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts::class)->postByID($identifier, $body, $query);
    }
}
