<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductDiscounts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/product-discounts/key={key} [operationId: delete.by.projectKey.product-discounts.key={key}] */
    /**
     * Delete ProductDiscount by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/product-discounts/key={key} [operationId: get.by.projectKey.product-discounts.key={key}] */
    /**
     * Get ProductDiscount by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/product-discounts/key={key} [operationId: head.by.projectKey.product-discounts.key={key}] */
    /**
     * Check if ProductDiscount exists by Key
     *
     * Checks if a ProductDiscount exists with the provided `key`. Returns a `200` status if the ProductDiscount exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/product-discounts/key={key} [operationId: post.by.projectKey.product-discounts.key={key}] */
    /**
     * Update ProductDiscount by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts\KeyKey::class)->post($identifier, $body, $query);
    }
}
