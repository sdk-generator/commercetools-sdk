<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductDiscounts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-discounts [operationId: get.by.projectKey.product-discounts] */
    /**
     * Query ProductDiscounts
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\Get $query = null): \CommercetoolsSDK\DTOs\Product\DiscountPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/product-discounts [operationId: head.by.projectKey.product-discounts] */
    /**
     * Check if ProductDiscount exists by Query Predicate
     *
     * Checks if one or more ProductDiscounts exist for the provided query predicate. Returns a `200` status if any ProductDiscounts match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/product-discounts [operationId: post.by.projectKey.product-discounts] */
    /**
     * Create ProductDiscount
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\DiscountDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\Post $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/product-discounts/{ID} [operationId: delete.by.projectKey.product-discounts.by.ID] */
    /**
     * Delete ProductDiscount by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/product-discounts/{ID} [operationId: get.by.projectKey.product-discounts.by.ID] */
    /**
     * Get ProductDiscount by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/product-discounts/{ID} [operationId: head.by.projectKey.product-discounts.by.ID] */
    /**
     * Check if ProductDiscount exists by ID
     *
     * Checks if a ProductDiscount exists with the provided `id`. Returns a `200` status if the ProductDiscount exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/product-discounts/{ID} [operationId: post.by.projectKey.product-discounts.by.ID] */
    /**
     * Update ProductDiscount by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\ByID $identifier, \CommercetoolsSDK\DTOs\Product\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts::class)->postByID($identifier, $body, $query);
    }
}
