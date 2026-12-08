<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class CartDiscounts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/cart-discounts [operationId: get.by.projectKey.cart-discounts] */
    /**
     * Query CartDiscounts
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\DiscountPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/cart-discounts [operationId: head.by.projectKey.cart-discounts] */
    /**
     * Check if CartDiscount exists by Query Predicate
     *
     * Checks if one or more CartDiscounts exist for the provided query predicate. Returns a `200` status if any CartDiscounts match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/cart-discounts [operationId: post.by.projectKey.cart-discounts] */
    /**
     * Create CartDiscount
     *
     * Creating a Cart Discount produces the [CartDiscountCreated](ctp:api:type:CartDiscountCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Cart\DiscountDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/cart-discounts/{ID} [operationId: delete.by.projectKey.cart-discounts.by.ID] */
    /**
     * Delete CartDiscount by ID
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/cart-discounts/{ID} [operationId: get.by.projectKey.cart-discounts.by.ID] */
    /**
     * Get CartDiscount by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/cart-discounts/{ID} [operationId: head.by.projectKey.cart-discounts.by.ID] */
    /**
     * Check if CartDiscount exists by ID
     *
     * Checks if a CartDiscount exists with the provided `id`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/cart-discounts/{ID} [operationId: post.by.projectKey.cart-discounts.by.ID] */
    /**
     * Update CartDiscount by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts::class)->postByID($identifier, $body, $query);
    }
}
